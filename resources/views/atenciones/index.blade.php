@extends('layouts.app')

@section('titulo', 'Atenciones')

@section('contenido')
    <div class="acciones" style="justify-content: space-between;">
        <h1>Atenciones médicas</h1>
        @if (auth()->user()->tieneRol('administrador', 'personal_medico'))
            <a href="{{ route('atenciones.create') }}" role="button">Registrar atención</a>
        @endif
    </div>

    <form method="GET" action="{{ route('atenciones.index') }}" class="grid">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por paciente, DNI o diagnóstico...">
        <button type="submit">Buscar</button>
        @if ($buscar !== '')
            <a href="{{ route('atenciones.index') }}" role="button" class="secondary">Limpiar</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Paciente</th>
                <th>Profesional</th>
                <th>Diagnóstico</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($atenciones as $atencion)
            <tr>
                <td>{{ $atencion->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    {{ $atencion->cita->paciente->apellidos }},
                    {{ $atencion->cita->paciente->nombres }}
                </td>
                <td>{{ $atencion->cita->personalMedico->apellidos }}</td>
                <td>{{ Str::limit($atencion->diagnostico, 50) }}</td>
                <td><a href="{{ route('atenciones.show', $atencion) }}">Ver ficha</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay atenciones registradas.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $atenciones->links() }}
@endsection