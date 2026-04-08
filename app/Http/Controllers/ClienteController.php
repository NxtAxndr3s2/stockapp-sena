<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('nombre')->paginate(15);

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|max:150',
            'documento' => 'required|max:30|unique:clientes,documento',
            'tipo_documento' => 'required|max:30',
            'telefono' => 'nullable|max:20',
            'ciudad' => 'nullable|max:80',
            'email' => 'nullable|email|max:100',
        ]);

        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre' => 'required|max:150',
            'documento' => 'required|max:30|unique:clientes,documento,' . $cliente->id,
            'tipo_documento' => 'required|max:30',
            'telefono' => 'nullable|max:20',
            'ciudad' => 'nullable|max:80',
            'email' => 'nullable|email|max:100',
        ]);

        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->salidas()->exists()) {
            return redirect()->route('clientes.index')
                ->with('error', 'No puedes eliminar un cliente con salidas registradas.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}