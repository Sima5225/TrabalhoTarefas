@extends('layout')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-semibold">Lista de Tarefas</h2>
            <p class="text-sm text-base-400">Veja as tarefas, filtre por estado ou procure por título e descrição.</p>
        </div>
        <a class="btn btn-primary btn-sm" href="{{ route('tarefas.create') }}">Criar Tarefa</a>
    </div>

    <form method="get" action="{{ route('tarefas.index') }}" class="card card-body bg-base-100 shadow-sm mb-6">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Procurar</span></label>
                <input type="text" name="q" value="{{ request('q') }}" class="input input-bordered" placeholder="Título ou descrição">
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Filtro</span></label>
                <select name="filter" class="select select-bordered">
                    <option value="">Todas</option>
                    <option value="not_concluded" {{ request('filter')=='not_concluded'?'selected':'' }}>Não concluídas</option>
                    <option value="por_iniciar" {{ request('filter')=='por_iniciar'?'selected':'' }}>Por Iniciar</option>
                </select>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Categoria</span></label>
                <select name="categoria_id" class="select select-bordered">
                    <option value="">-- Todas --</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ request('categoria_id') == $c->id ? 'selected' : '' }}>{{ $c->nomeCategoria }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-secondary w-full">Aplicar</button>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="table w-full table-zebra">
        <thead>
            <tr>
                <th>Título</th>
                <th>Categoria</th>
                <th>Estado</th>
                <th>Criada</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tarefas as $t)
                <tr>
                    <td><a class="link link-primary" href="{{ route('tarefas.show', $t->id) }}">{{ $t->tarefa }}</a></td>
                    <td>{{ optional($t->categoria)->nomeCategoria }}</td>
                    <td>{{ $t->estado }}</td>
                    <td>{{ $t->created_at }}</td>
                    <td class="flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-ghost" href="{{ route('tarefas.edit', $t->id) }}">Editar</a>
                        <form class="inline" method="post" action="{{ route('tarefas.destroy', $t->id) }}" onsubmit="return confirm('Eliminar?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error">Eliminar</button>
                        </form>
                        @if($t->estado !== 'Em Curso')
                            <form class="inline" method="post" action="{{ route('tarefas.start', $t->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-secondary">Começar</button>
                            </form>
                        @endif
                        @if($t->estado !== 'Concluída')
                            <form class="inline" method="post" action="{{ route('tarefas.complete', $t->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Concluir</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Nenhuma tarefa encontrada.</td></tr>
            @endforelse
        </tbody>
    </table>

@endsection
