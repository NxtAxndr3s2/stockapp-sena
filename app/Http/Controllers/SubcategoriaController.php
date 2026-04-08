<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Subcategoria;
use Illuminate\Http\Request;

class SubcategoriaController extends Controller
{
    public function index()
    {
        $subcategorias = Subcategoria::with('categoria')->get();
        return view('subcategorias.index', compact('subcategorias'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('subcategorias.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100',
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|max:500',
        ]);

        Subcategoria::create($data);

        return redirect()->route('subcategorias.index')
            ->with('success', 'Subcategoria creada.');
    }

    public function edit(Subcategoria $subcategoria)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('subcategorias.edit', compact('subcategoria', 'categorias'));
    }

    public function update(Request $request, Subcategoria $subcategoria)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100',
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|max:500',
        ]);

        $subcategoria->update($data);

        return redirect()->route('subcategorias.index')
            ->with('success', 'Subcategoria actualizada.');
    }

    public function destroy(Subcategoria $subcategoria)
    {
        if ($subcategoria->productos()->count() > 0) {
            return redirect()->route('subcategorias.index')
                ->with('error', 'No puedes eliminar una subcategoria con productos.');
        }

        $subcategoria->delete();

        return redirect()->route('subcategorias.index')
            ->with('success', 'Subcategoria eliminada.');
    }
}
