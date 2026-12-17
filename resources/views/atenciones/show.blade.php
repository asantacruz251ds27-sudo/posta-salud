@extends('layouts.app')

@section('titulo', 'Ficha de atención')

@section('contenido')
    <h1>Ficha de atención #{{ $atencion->id }}</h1>
    <p><small>Registrada el {{ $atencion->created_at->format('d/m/Y H:i') }}</small></p>

    <article>
        <dl>
            <dt>Paciente</dt>
            <dd>
                <a href="{{ route('pacientes.show', $atencion->cita->paciente) }}">
                    {{ $atencion->cita->paciente->apellidos }}, {{ $atencion->cita->paciente->nombres }}
                </a>
                · DNI {{ $atencion->cita->paciente->dni }}
            </dd>

            <dt>Profesional que atendió</dt>
            <dd>
                {{ $atencion->cita->personalMedico->nombres }}
                {{ $atencion->cita->personalMedico->apellidos }}
                · {{ $atencion->cita->personalMedico->especialidad }}
            </dd>

            <dt>Cita asociada</dt>
            <dd>
                <a href="{{ route('citas.show', $atencion->cita) }}">
                    Cita del {{ $atencion->cita->fecha_hora->format('d/m/Y H:i') }}
                </a>
                — Motivo: {{ $atencion->cita->motivo }}
            </dd>

            <dt>Diagnóstico</dt>
            <dd><strong>{{ $atencion->diagnostico }}</strong></dd>

            <dt>Tratamiento</dt>
            <dd style="white-space: pre-line;">{{ $atencion->tratamiento }}</dd>

            @if ($atencion->observaciones)
                <dt>Observaciones</dt>
                <dd style="white-space: pre-line;">{{ $atencion->observaciones }}</dd>
            @endif
        </dl>
    </article>

    <div class="acciones">
        <a href="{{ route('atenciones.index') }}" role="button" class="secondary">Volver a atenciones</a>
        <a href="{{ route('citas.show', $atencion->cita) }}">Ver cita</a>
    </div>
@endsection