@extends('layouts.app')
@section('title','lista de setores')
@section('content')

<h1>Lista de setores</h1>
<a class="btn btn-primary" href="{{ route('setores.create') }}" role="button">novo</a>

<table class="table">
        <thead class="table-info">
            <th>ID</th>
            <th>Nome</th>
            <th>opções</th>
        </thead>
        <tbody>
@foreach ($setores as $setor)
<tr class="table-info">
  <td>{{ $setor->id }}</td>
    <td>{{ $setor->nome }}</td>
    <td>
    <a class="btn btn-primary" href="{{ route('setores.show', $setor->id) }}" role="button">
        show
    </a>
    <a class="btn btn-primary" href="{{ route('setores.edit', $setor->id) }}" role="button">
        Editar
    </a>
    <form action="{{ route('setores.destroy', $setor->id) }}" method="post">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm">Excluir</button>
</form>
</td>
</tr>
@endforeach 
        </tbody>
</table>
@endsection