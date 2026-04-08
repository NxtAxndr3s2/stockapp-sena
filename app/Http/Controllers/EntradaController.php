<?php

namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntradaController extends Controller
{
    public function index()
    {
        $entradas = Entrada::with(['proveedor', 'user'])
            ->orderByDesc('fecha')
            ->paginate(15);

        return view('entradas.index', compact('entradas'));
    }

    public function create(Request $request)
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();

        $productoPreseleccionadoId = (int) $request->query('producto_id');

        if (!$productos->pluck('id')->contains($productoPreseleccionadoId)) {
            $productoPreseleccionadoId = null;
        }

        return view('entradas.create', compact('proveedores', 'productos', 'productoPreseleccionadoId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'fecha' => 'required|date',
            'observaciones' => 'nullable|max:500',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $total = collect($data['productos'])->sum(function (array $item) {
                    return $item['cantidad'] * $item['precio'];
                });

                $entrada = Entrada::create([
                    'proveedor_id' => $data['proveedor_id'],
                    'fecha' => $data['fecha'],
                    'observaciones' => $data['observaciones'] ?? null,
                    'total' => $total,
                    'user_id' => auth()->id(),
                ]);

                foreach ($data['productos'] as $item) {
                    $producto = Producto::findOrFail($item['id']);
                    $stockAntes = $producto->stock_actual;

                    $entrada->productos()->attach($producto->id, [
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                    ]);

                    $producto->increment('stock_actual', $item['cantidad']);

                    Movimiento::create([
                        'producto_id' => $producto->id,
                        'tipo' => 'entrada',
                        'cantidad' => $item['cantidad'],
                        'stock_antes' => $stockAntes,
                        'stock_despues' => $stockAntes + $item['cantidad'],
                        'referencia_tipo' => 'entrada',
                        'referencia_id' => $entrada->id,
                        'user_id' => auth()->id(),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('entradas.index')
            ->with('success', 'Entrada registrada y stock actualizado.');
    }

    public function show(Entrada $entrada)
    {
        $entrada->load(['proveedor', 'user', 'productos']);

        return view('entradas.show', compact('entrada'));
    }
}