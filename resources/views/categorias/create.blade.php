@extends('layout')

@section('content')
    <h2>Criar Categoria</h2>

    <form method="post" action="{{ route('categorias.store') }}">
        @csrf
        <div>
            <label>Nome: <input type="text" name="nomeCategoria" value="{{ old('nomeCategoria') }}" required></label>
        </div>
        <button type="submit">Criar</button>
    </form>
@endsection
