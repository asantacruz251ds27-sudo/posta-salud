@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Usuarios del sistema</h1>
        <a href="{{ route('usuarios.create') }}" role="button">+ Nuevo usuario</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Vínculo médico</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->nombreRol() }}</td>
                    <td>{{ $u->personalMedico?->especialidad ?? '—' }}</td>
                    <td class="acciones">
                        <a href="{{ route('usuarios.edit', $u) }}">Editar</a>

                        @if (! $u->is(auth()->user()))
                            <form method="POST" action="{{ route('usuarios.destroy', $u) }}"
                                  onsubmit="return confirm('¿Eliminar a este usuario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary outline">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $usuarios->links() }}
@endsection