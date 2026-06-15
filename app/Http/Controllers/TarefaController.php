<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\Categorias;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index(Request $request)
    {
        $query = Tarefa::with('categoria')->orderBy('created_at', 'desc');

        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'not_concluded') {
                $query->where('estado', '!=', 'Concluída');
            } elseif ($filter === 'por_iniciar') {
                $query->where('estado', 'Por Iniciar');
            }
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function($qwhere) use ($q) {
                $qwhere->where('tarefa', 'like', "%{$q}%")
                       ->orWhere('descricao', 'like', "%{$q}%");
            });
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->input('categoria_id'));
        }

        $tarefas = $query->get();

        $categorias = Categorias::orderBy('nomeCategoria')->get();

        return view('tarefas.index', compact('tarefas', 'categorias'));
    }

    public function create()
    {
        $categorias = Categorias::orderBy('nomeCategoria')->get();
        return view('tarefas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tarefa' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        $data['estado'] = 'Por Iniciar';

        $tarefa = Tarefa::create($data);

        return redirect()->route('tarefas.index')->with('success', 'Tarefa criada.');
    }

    public function show($id)
    {
        $tarefa = Tarefa::with('categoria')->findOrFail($id);
        return view('tarefas.show', compact('tarefa'));
    }

    public function edit($id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $categorias = Categorias::orderBy('nomeCategoria')->get();
        return view('tarefas.edit', compact('tarefa', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $tarefa = Tarefa::findOrFail($id);

        $data = $request->validate([
            'tarefa' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'estado' => 'nullable|string',
        ]);

        $tarefa->update($data);

        return redirect()->route('tarefas.index')->with('success', 'Tarefa atualizada.');
    }

    public function destroy($id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->delete();
        return redirect()->route('tarefas.index')->with('success', 'Tarefa eliminada.');
    }

    public function start($id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->estado = 'Em Curso';
        $tarefa->save();
        return redirect()->back()->with('success', 'Tarefa iniciada.');
    }

    public function complete($id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->estado = 'Concluída';
        $tarefa->save();
        return redirect()->back()->with('success', 'Tarefa concluída.');
    }
}
