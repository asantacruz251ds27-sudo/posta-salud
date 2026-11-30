@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
    <h1>Editar usuario: {{ $usuario->name }}</h1>

    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
        @csrf
        @method('PUT')
        @include('usuarios._form')

        <div class="acciones">
            <button type="submit">Actualizar usuario</button>
            <a href="{{ route('usuarios.index') }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection