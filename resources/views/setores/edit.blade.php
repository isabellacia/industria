@extends('layouts.app')
@section('title','editar setor')
@section('content')

<h1>editar setor</h1>
<form action="{{ route('setores.update' ,$setor->id) }}" method="post" class="conteiner mt-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="" class="form">Nome</label>
        <input type="text" name="nome" id="nome" class="form-control" value="{{ $setor->nome }}">
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
</form>

@endsection