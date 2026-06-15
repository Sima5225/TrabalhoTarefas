@extends('layout')

@section('content')
    <h2>Lista de Tarefas</h2>

    <div style="margin-bottom:10px">
        <a href="{{ route('tarefas.create') }}">Criar Tarefa</a>
    </div>

    <form method="get" action="{{ route('tarefas.index') }}">
        <label>Procurar: <input type="text" name="q" value="{{ request('q') }}"></label>
        <label>Filtro:
            <select name="filter">
                <option value="">Todas</option>
                <option value="not_concluded" {{ request('filter')=='not_concluded'?'selected':'' }}>Não concluídas</option>
                <option value="por_iniciar" {{ request('filter')=='por_iniciar'?'selected':'' }}>Por Iniciar</option>
            </select>
        </label>
        <label>Categoria:
            <select name="categoria_id">
                <option value="">-- Todas --</option>
                @foreach($categorias as $c)
                    <option value="{{ $c->id }}" {{ request('categoria_id') == $c->id ? 'selected' : '' }}>{{ $c->nomeCategoria }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Aplicar</button>
    </form>

    <table>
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
                    <td><a href="{{ route('tarefas.show', $t->id) }}">{{ $t->tarefa }}</a></td>
                    <td>{{ optional($t->categoria)->nomeCategoria }}</td>
                    <td>{{ $t->estado }}</td>
                    <td>{{ $t->created_at }}</td>
                    <td>
                        <a href="{{ route('tarefas.edit', $t->id) }}">Editar</a> |
                        <form class="inline" method="post" action="{{ route('tarefas.destroy', $t->id) }}" onsubmit="return confirm('Eliminar?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                        @if($t->estado !== 'Em Curso')
                            <form class="inline" method="post" action="{{ route('tarefas.start', $t->id) }}">
                                @csrf
                                <button type="submit">Começar</button>
                            </form>
                        @endif
                        @if($t->estado !== 'Concluída')
                            <form class="inline" method="post" action="{{ route('tarefas.complete', $t->id) }}">
                                @csrf
                                <button type="submit">Concluir</button>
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
