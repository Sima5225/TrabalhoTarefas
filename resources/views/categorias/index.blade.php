@extends('layout')

@section('content')
    <h2>Categorias</h2>

    <div style="margin-bottom:10px"><a href="{{ route('categorias.create') }}">Criar Categoria</a></div>

    <table>
        <thead>
            <tr><th>Nome</th><th>Tarefas</th><th>Ações</th></tr>
        </thead>
        <tbody>
            @foreach($categorias as $c)
                <tr>
                    <td><a href="{{ route('categorias.show', $c->id) }}">{{ $c->nomeCategoria }}</a></td>
                    <td>{{ $c->tarefas_count }}</td>
                    <td>
                        <a href="{{ route('categorias.edit', $c->id) }}">Editar</a> |
                        <form class="inline" method="post" action="{{ route('categorias.destroy', $c->id) }}" onsubmit="return confirm('Eliminar categoria?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Estatísticas de Tarefas por Categoria</h2>
    <p>Total de tarefas cadastradas: {{ $categorias->sum('tarefas_count') }}</p>
    <table>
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
@endsection
