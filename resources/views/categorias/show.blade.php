@extends('layout')

@section('content')
    <h2>Categoria: {{ $categoria->nomeCategoria }}</h2>

    <h3>Tarefas</h3>
    <ul>
        @forelse($categoria->tarefas as $t)
            <li><a href="{{ route('tarefas.show', $t->id) }}">{{ $t->tarefa }}</a> — {{ $t->estado }}</li>
        @empty
            <li>Sem tarefas nesta categoria.</li>
        @endforelse
    </ul>

    <p><a href="{{ route('categorias.index') }}">Voltar</a></p>
@endsection
