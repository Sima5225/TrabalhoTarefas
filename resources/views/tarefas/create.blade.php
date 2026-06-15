@extends('layout')

@section('content')
    <h2>Criar Tarefa</h2>

    <form method="post" action="{{ route('tarefas.store') }}">
        @csrf
        <div>
            <label>Título: <input type="text" name="tarefa" value="{{ old('tarefa') }}" required></label>
        </div>
        <div>
            <label>Descrição:<br>
                <textarea name="descricao">{{ old('descricao') }}</textarea>
            </label>
        </div>
        <div>
            <label>Categoria:
                <select name="categoria_id">
                    <option value="">-- Nenhuma --</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ old('categoria_id') == $c->id ? 'selected' : '' }}>{{ $c->nomeCategoria }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="submit">Criar</button>
    </form>
@endsection
