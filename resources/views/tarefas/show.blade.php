@extends('layout')

@section('content')
    <h2>Detalhes da Tarefa</h2>

    <h3>{{ $tarefa->tarefa }}</h3>
    <p><strong>Categoria:</strong> {{ optional($tarefa->categoria)->nomeCategoria }}</p>
    <p><strong>Estado:</strong> {{ $tarefa->estado }}</p>
    <p><strong>Criada:</strong> {{ $tarefa->created_at }}</p>
    <p><strong>Descrição:</strong></p>
    <p>{{ $tarefa->descricao }}</p>

    <p>
        <a href="{{ route('tarefas.edit', $tarefa->id) }}">Editar</a> |
        <a href="{{ route('tarefas.index') }}">Voltar</a>
    </p>
@endsection
