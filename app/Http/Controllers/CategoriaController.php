<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categorias::withCount('tarefas')->orderBy('nomeCategoria')->get();
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomeCategoria' => 'required|string|max:255|unique:categorias,nomeCategoria',
        ]);

        Categorias::create($data);

        return redirect()->route('categorias.index')->with('success', 'Categoria criada.');
    }

    public function show($id)
    {
        $categoria = Categorias::with('tarefas')->findOrFail($id);
        return view('categorias.show', compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = Categorias::findOrFail($id);
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $categoria = Categorias::findOrFail($id);

        $data = $request->validate([
            'nomeCategoria' => 'required|string|max:255|unique:categorias,nomeCategoria,' . $categoria->id,
        ]);

        $categoria->update($data);

        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy($id)
    {
        $categoria = Categorias::withCount('tarefas')->findOrFail($id);
        if ($categoria->tarefas_count > 0) {
            return redirect()->back()->with('error', 'Não é possível eliminar a categoria com tarefas associadas.');
        }

        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoria eliminada.');
    }
}
