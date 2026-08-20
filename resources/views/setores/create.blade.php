@extends('layouts.app')
@section('title','cadrasto de setor')
@section('content')

<h1>cadrastar setor</h1>
<form action="{{ route('setores.store') }}" method="post" class="conteiner mt-4">
    @csrf
    <div class="mb-3">
        <label for="" class="form">Nome</label>
        <input type="text" name="nome" id="nome" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
</form>

@endsection