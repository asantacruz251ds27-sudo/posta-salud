@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <h1>Registrar nuevo usuario</h1>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf
        @include('usuarios._form')

        <div class="acciones">
            <button type="submit">Guardar usuario</button>
            <a href="{{ route('usuarios.index') }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection