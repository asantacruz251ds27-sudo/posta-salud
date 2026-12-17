@extends('layouts.app')

@section('titulo', 'Registrar atención')

@section('contenido')
    <h1>Registrar atención médica</h1>

    <form method="POST" action="{{ route('atenciones.store') }}" novalidate>
        @csrf

        <label>Cita a atender
            <select name="cita_id" required>
                <option value="">-- Selecciona una cita pendiente o confirmada --</option>
                @foreach ($citas as $c)
                    <option value="{{ $c->id }}"
                        @selected((int) old('cita_id', $citaSeleccionada) === $c->id)>
                        {{ $c->fecha_hora->format('d/m/Y H:i') }} ·
                        {{ $c->paciente->apellidos }}, {{ $c->paciente->nombres }}
                        (Dr(a). {{ $c->personalMedico->apellidos }})
                    </option>
                @endforeach
            </select>
            @error('cita_id') <small style="color: #b3261e;">{{ $message }}</small> @enderror
        </label>

        <label>Diagnóstico
            <input type="text" name="diagnostico" value="{{ old('diagnostico') }}"
                   placeholder="Ej. Faringitis aguda" required>
            @error('diagnostico') <small style="color: #b3261e;">{{ $message }}</small> @enderror
        </label>

        <label>Tratamiento e indicaciones
            <textarea name="tratamiento" rows="4" required
                      placeholder="Medicamentos, dosis y recomendaciones...">{{ old('tratamiento') }}</textarea>
            @error('tratamiento') <small style="color: #b3261e;">{{ $message }}</small> @enderror
        </label>

        <label>Observaciones adicionales (opcional)
            <textarea name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
            @error('observaciones') <small style="color: #b3261e;">{{ $message }}</small> @enderror
        </label>

        <div class="acciones">
            <button type="submit">Guardar atención</button>
            <a href="{{ route('atenciones.index') }}">Cancelar</a>
        </div>
    </form>
@endsection