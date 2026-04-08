<?php

namespace App\Http\Controllers;

use App\Models\Factura;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::with(['salida.cliente', 'salida.user'])
            ->orderByDesc('id')
            ->paginate(15);

        return view('facturas.index', compact('facturas'));
    }

    public function show(Factura $factura)
    {
        $factura->load(['salida.cliente', 'salida.user', 'salida.productos']);

        return view('facturas.show', compact('factura'));
    }
}