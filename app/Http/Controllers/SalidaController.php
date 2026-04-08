<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Salida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalidaController extends Controller
{
    private const IVA_RATE = 0.19;

    public function index()
    {
        $salidas = Salida::with(['user', 'cliente', 'factura'])
            ->orderByDesc('fecha')
            ->paginate(15);

        return view('salidas.index', compact('salidas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)
            ->where('stock_actual', '>', 0)
            ->orderBy('nombre')
            ->get();

        $clientes = Cliente::orderBy('nombre')->get();

        return view('salidas.create', compact('productos', 'clientes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha' => 'required|date',
            'cliente_id' => 'required|exists:clientes,id',
            'observaciones' => 'nullable|max:500',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($data) {
                foreach ($data['productos'] as $item) {
                    $producto = Producto::findOrFail($item['id']);

                    if ($producto->stock_actual < $item['cantidad']) {
                        throw new \RuntimeException(
                            'Stock insuficiente para: ' . $producto->nombre .
                            '. Disponible: ' . $producto->stock_actual
                        );
                    }
                }

                $subtotal = collect($data['productos'])->sum(function (array $item) {
                    return $item['cantidad'] * $item['precio'];
                });

                $salida = Salida::create([
                    'fecha' => $data['fecha'],
                    'cliente_id' => $data['cliente_id'],
                    'observaciones' => $data['observaciones'] ?? null,
                    'total' => $subtotal,
                    'user_id' => auth()->id(),
                ]);

                foreach ($data['productos'] as $item) {
                    $producto = Producto::findOrFail($item['id']);
                    $stockAntes = $producto->stock_actual;

                    $salida->productos()->attach($producto->id, [
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                    ]);

                    $producto->decrement('stock_actual', $item['cantidad']);

                    Movimiento::create([
                        'producto_id' => $producto->id,
                        'tipo' => 'salida',
                        'cantidad' => $item['cantidad'],
                        'stock_antes' => $stockAntes,
                        'stock_despues' => $stockAntes - $item['cantidad'],
                        'referencia_tipo' => 'salida',
                        'referencia_id' => $salida->id,
                        'user_id' => auth()->id(),
                    ]);
                }

                $iva = round($subtotal * self::IVA_RATE, 2);

                Factura::create([
                    'salida_id' => $salida->id,
                    'numero_factura' => $this->generarNumeroFactura(),
                    'subtotal' => $subtotal,
                    'iva' => $iva,
                    'total' => $subtotal + $iva,
                    'estado' => 'emitida',
                ]);
            });
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('salidas.index')
            ->with('success', 'Salida registrada, stock actualizado y factura generada.');
    }

    public function show(Salida $salida)
    {
        $salida->load(['user', 'cliente', 'productos', 'factura']);

        return view('salidas.show', compact('salida'));
    }

    private function generarNumeroFactura(): string
    {
        $next = (Factura::max('id') ?? 0) + 1;

        return 'FACT-' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}