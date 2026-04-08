<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('subcategorias')->get();
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100|unique:categorias,nombre',
            'descripcion' => 'nullable|max:500',
        ]);

        Categoria::create($data);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria creada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|max:500',
        ]);

        $categoria->update($data);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->subcategorias()->count() > 0) {
            return redirect()->route('categorias.index')
                ->with('error', 'No puedes eliminar una categoria con subcategorias asociadas.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria eliminada.');
    }
}
