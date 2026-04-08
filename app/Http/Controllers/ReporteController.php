<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class ReporteController extends Controller
{
    public function inventario()
    {
        $productos = Producto::with('subcategoria.categoria')
            ->orderBy('nombre')
            ->get();

        $totalInventarioCompra = $productos->sum(function (Producto $producto) {
            return $producto->stock_actual * $producto->precio_compra;
        });

        $totalInventarioVenta = $productos->sum(function (Producto $producto) {
            return $producto->stock_actual * $producto->precio_venta;
        });

        return view('reportes.inventario', compact(
            'productos',
            'totalInventarioCompra',
            'totalInventarioVenta'
        ));
    }
}