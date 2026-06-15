@extends('layout')

@section('content')
    <h2>Editar Categoria</h2>

    <form method="post" action="{{ route('categorias.update', $categoria->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Nome: <input type="text" name="nomeCategoria" value="{{ old('nomeCategoria', $categoria->nomeCategoria) }}" required></label>
        </div>
        <button type="submit">Salvar</button>
    </form>
@endsection
