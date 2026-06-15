@extends('layout')

@section('content')
    <h2>Editar Tarefa</h2>

    <form method="post" action="{{ route('tarefas.update', $tarefa->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Título: <input type="text" name="tarefa" value="{{ old('tarefa', $tarefa->tarefa) }}" required></label>
        </div>
        <div>
            <label>Descrição:<br>
                <textarea name="descricao">{{ old('descricao', $tarefa->descricao) }}</textarea>
            </label>
        </div>
        <div>
            <label>Categoria:
                <select name="categoria_id">
                    <option value="">-- Nenhuma --</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ $tarefa->categoria_id == $c->id ? 'selected' : '' }}>{{ $c->nomeCategoria }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div>
            <label>Estado:
                <select name="estado">
                    <option value="Por Iniciar" {{ $tarefa->estado=='Por Iniciar'?'selected':'' }}>Por Iniciar</option>
                    <option value="Em Curso" {{ $tarefa->estado=='Em Curso'?'selected':'' }}>Em Curso</option>
                    <option value="Concluída" {{ $tarefa->estado=='Concluída'?'selected':'' }}>Concluída</option>
                </select>
            </label>
        </div>
        <button type="submit">Salvar</button>
    </form>
@endsection
