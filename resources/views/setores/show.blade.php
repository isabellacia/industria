@extends('layouts.app')
@section('title','editar setor')
@section('content')

<h1>editar setor</h1>
<p>ID: {{ $setor->id}}</p>
<p>Nome: {{ $setor->nome}}</p>

@endsection