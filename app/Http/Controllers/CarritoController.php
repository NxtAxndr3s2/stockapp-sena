<?php

namespace App\Http\Controllers;

use App\Models\CarritoItem;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Salida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    private const IVA_RATE = 0.19;

    public function index()
    {
        $items = CarritoItem::with('producto.subcategoria.categoria')
            ->where('user_id', auth()->id())
            ->orderByDesc('updated_at')
            ->get();

        $clientes = Cliente::orderBy('nombre')->get();

        $subtotal = $items->sum(function (CarritoItem $item) {
            return ($item->producto?->precio_venta ?? 0) * $item->cantidad;
        });

        $iva = round($subtotal * self::IVA_RATE, 2);
        $total = $subtotal + $iva;

        return view('carrito.index', compact('items', 'clientes', 'subtotal', 'iva', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'nullable|integer|min:1',
        ]);

        $cantidad = (int) ($data['cantidad'] ?? 1);

        $producto = Producto::findOrFail($data['producto_id']);

        if (!$producto->estado) {
            return redirect()->back()->with('error', 'El producto no esta disponible para venta.');
        }

        if ($producto->stock_actual <= 0) {
            return redirect()->back()->with('error', 'El producto no tiene stock disponible.');
        }

        $item = CarritoItem::firstOrNew([
            'user_id' => auth()->id(),
            'producto_id' => $producto->id,
        ]);

        $nuevaCantidad = (int) ($item->cantidad ?? 0) + $cantidad;

        if ($nuevaCantidad > $producto->stock_actual) {
            return redirect()->back()->with(
                'error',
                'No puedes agregar esa cantidad de ' . $producto->nombre . '. Stock disponible: ' . $producto->stock_actual
            );
        }

        $item->cantidad = $nuevaCantidad;
        $item->save();

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CarritoItem $carritoItem)
    {
        $this->assertOwnership($carritoItem);

        $data = $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = $carritoItem->producto;

        if (!$producto || !$producto->estado) {
            return redirect()->route('carrito.index')->with('error', 'Este producto ya no esta disponible.');
        }

        if ($data['cantidad'] > $producto->stock_actual) {
            return redirect()->route('carrito.index')->with(
                'error',
                'Stock insuficiente para ' . $producto->nombre . '. Disponible: ' . $producto->stock_actual
            );
        }

        $carritoItem->update([
            'cantidad' => $data['cantidad'],
        ]);

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }

    public function destroy(CarritoItem $carritoItem)
    {
        $this->assertOwnership($carritoItem);

        $carritoItem->delete();

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        CarritoItem::where('user_id', auth()->id())->delete();

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado correctamente.');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'nullable|date',
            'observaciones' => 'nullable|max:500',
        ]);

        $userId = auth()->id();
        $salidaCreada = null;

        try {
            DB::transaction(function () use (&$salidaCreada, $data, $userId) {
                $items = CarritoItem::with('producto')
                    ->where('user_id', $userId)
                    ->orderBy('id')
                    ->get();

                if ($items->isEmpty()) {
                    throw new \RuntimeException('Tu carrito esta vacio.');
                }

                $productos = Producto::whereIn('id', $items->pluck('producto_id')->all())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $lineas = [];

                foreach ($items as $item) {
                    $producto = $productos->get($item->producto_id);

                    if (!$producto || !$producto->estado) {
                        throw new \RuntimeException('Hay productos no disponibles en tu carrito.');
                    }

                    if ($item->cantidad > $producto->stock_actual) {
                        throw new \RuntimeException(
                            'Stock insuficiente para: ' . $producto->nombre .
                            '. Disponible: ' . $producto->stock_actual
                        );
                    }

                    $precio = (float) $producto->precio_venta;
                    $subtotal += $item->cantidad * $precio;

                    $lineas[] = [
                        'item' => $item,
                        'producto' => $producto,
                        'precio' => $precio,
                    ];
                }

                $salida = Salida::create([
                    'fecha' => $data['fecha'] ?? now()->toDateString(),
                    'cliente_id' => $data['cliente_id'],
                    'observaciones' => $data['observaciones'] ?? null,
                    'total' => round($subtotal, 2),
                    'user_id' => $userId,
                ]);

                foreach ($lineas as $linea) {
                    /** @var Producto $producto */
                    $producto = $linea['producto'];
                    /** @var CarritoItem $item */
                    $item = $linea['item'];
                    $precio = $linea['precio'];

                    $stockAntes = $producto->stock_actual;

                    $salida->productos()->attach($producto->id, [
                        'cantidad' => $item->cantidad,
                        'precio_unitario' => $precio,
                    ]);

                    $producto->decrement('stock_actual', $item->cantidad);

                    Movimiento::create([
                        'producto_id' => $producto->id,
                        'tipo' => 'salida',
                        'cantidad' => $item->cantidad,
                        'stock_antes' => $stockAntes,
                        'stock_despues' => $stockAntes - $item->cantidad,
                        'referencia_tipo' => 'salida',
                        'referencia_id' => $salida->id,
                        'user_id' => $userId,
                    ]);
                }

                $iva = round($subtotal * self::IVA_RATE, 2);

                Factura::create([
                    'salida_id' => $salida->id,
                    'numero_factura' => $this->generarNumeroFactura(),
                    'subtotal' => round($subtotal, 2),
                    'iva' => $iva,
                    'total' => round($subtotal + $iva, 2),
                    'estado' => 'emitida',
                ]);

                CarritoItem::where('user_id', $userId)->delete();

                $salidaCreada = $salida;
            });
        } catch (\Throwable $e) {
            return redirect()->route('carrito.index')->with('error', $e->getMessage());
        }

        return redirect()
            ->route('salidas.show', $salidaCreada)
            ->with('success', 'Compra finalizada. El stock fue actualizado correctamente.');
    }

    private function generarNumeroFactura(): string
    {
        // PostgreSQL no permite FOR UPDATE sobre funciones de agregacion (MAX),
        // por eso bloqueamos la ultima fila y calculamos el consecutivo desde ahi.
        $ultimaFactura = Factura::query()
            ->select('id')
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        $next = ((int) ($ultimaFactura?->id ?? 0)) + 1;

        return 'FACT-' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    private function assertOwnership(CarritoItem $carritoItem): void
    {
        if ((int) $carritoItem->user_id !== (int) auth()->id()) {
            abort(403);
        }
    }
}
