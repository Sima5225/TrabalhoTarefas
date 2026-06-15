@extends('layout')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-semibold">Categorias</h2>
            <p class="text-sm text-base-400">Gerencie categorias e visualize a distribuição das tarefas.</p>
        </div>
        <a class="btn btn-primary btn-sm" href="{{ route('categorias.create') }}">Criar Categoria</a>
    </div>

    <div class="overflow-x-auto mb-8">
        <table class="table w-full table-zebra">
        <thead>
            <tr><th>Nome</th><th>Tarefas</th><th>Ações</th></tr>
        </thead>
        <tbody>
            @foreach($categorias as $c)
                <tr>
                    <td><a class="link link-primary" href="{{ route('categorias.show', $c->id) }}">{{ $c->nomeCategoria }}</a></td>
                    <td>{{ $c->tarefas_count }}</td>
                    <td class="flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-ghost" href="{{ route('categorias.edit', $c->id) }}">Editar</a>
                        <form class="inline" method="post" action="{{ route('categorias.destroy', $c->id) }}" onsubmit="return confirm('Eliminar categoria?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="text-2xl font-semibold mt-8 mb-4">Estatísticas de Tarefas por Categoria</h2>
    <p class="mb-4">Total de tarefas cadastradas: <strong>{{ $categorias->sum('tarefas_count') }}</strong></p>
    <div class="overflow-x-auto">
        <table class="table w-full table-zebra">
            <thead>
                <tr><th>Categoria</th><th>Quantidade</th><th>Percentual</th></tr>
            </thead>
            <tbody>
                @foreach($categorias as $c)
                    <tr>
                        <td>{{ $c->nomeCategoria }}</td>
                        <td>{{ $c->tarefas_count }}</td>
                        <td>{{ $categorias->sum('tarefas_count') ? number_format($c->tarefas_count / $categorias->sum('tarefas_count') * 100, 1) : 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
