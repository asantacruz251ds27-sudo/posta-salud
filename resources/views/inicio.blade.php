@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @php
        $usuario = auth()->user();
        $esAdmin = $usuario->tieneRol('administrador');
        $esRecepcion = $usuario->tieneRol('recepcion');
        $esMedico = $usuario->tieneRol('personal_medico');

        $totalPacientes = \App\Models\Paciente::count();
        $totalMedicos   = \App\Models\PersonalMedico::count();
        $totalUsuarios  = \App\Models\User::count();
        $totalCitas     = \App\Models\Cita::count();
        $citasHoy       = \App\Models\Cita::delDia(today())->where('estado', '!=', 'cancelada')->count();
        $totalAtenciones = \App\Models\Atencion::count();
    @endphp

    <style>
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .dash-header h1 { margin-bottom: .25rem; }
        .dash-header p  { margin: 0; color: var(--pico-muted-color); }
        .rol-badge {
            padding: .35rem .9rem;
            border-radius: 999px;
            border: 1px solid #2f7d52;
            color: #4ade80;
            background: rgba(47, 125, 82, .15);
            font-size: .85rem;
            font-weight: 600;
        }
        .dash-section-title {
            font-size: 1.15rem;
            margin: 1.75rem 0 .9rem;
        }
        .dash-grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .dash-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        .dash-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.25rem;
            border-radius: .65rem;
            border: 1px solid var(--pico-muted-border-color);
            background: var(--pico-card-background-color);
            text-decoration: none;
            color: inherit;
            transition: border-color .2s, transform .15s;
        }
        .dash-card:hover {
            border-color: var(--pico-primary);
            transform: translateY(-2px);
        }
        .dash-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: .75rem;
        }
        .dash-icon {
            font-size: 1.35rem;
            color: #4ade80;
        }
        .dash-count {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }
        .dash-title {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: .2rem;
        }
        .dash-sub {
            font-size: .85rem;
            color: var(--pico-muted-color);
        }
        .dash-arrow {
            align-self: flex-end;
            margin-top: .75rem;
            color: var(--pico-muted-color);
            font-size: .95rem;
        }
    </style>

    {{-- Cabecera de bienvenida --}}
    <div class="dash-header">
        <div>
            <h1>¡Bienvenido a CENTRO DE SALUD LOS DESTRIPADORES!</h1>
            <p>Gestiona todos los módulos de tu centro de salud.</p>
        </div>
        <span class="rol-badge">{{ $usuario->nombreRol() }}</span>
    </div>

    {{-- Accesos rápidos según el rol --}}
    <h2 class="dash-section-title">Accesos rápidos</h2>
    <div class="dash-grid-4">
        @if ($esAdmin || $esRecepcion)
            <a href="{{ route('pacientes.create') }}" class="dash-card">
                <div class="dash-card-top"><span class="dash-icon">👤+</span></div>
                <div class="dash-title">Nuevo paciente</div>
            </a>
        @endif

        @if ($esAdmin)
            <a href="{{ route('personal-medico.create') }}" class="dash-card">
                <div class="dash-card-top"><span class="dash-icon">🩺+</span></div>
                <div class="dash-title">Nuevo personal médico</div>
            </a>
        @endif

        @if ($esAdmin || $esRecepcion)
            <a href="{{ route('citas.create') }}" class="dash-card">
                <div class="dash-card-top"><span class="dash-icon">📅+</span></div>
                <div class="dash-title">Nueva cita</div>
            </a>
        @endif

        @if ($esAdmin || $esMedico)
            <a href="{{ route('atenciones.create') }}" class="dash-card">
                <div class="dash-card-top"><span class="dash-icon">📋+</span></div>
                <div class="dash-title">Nueva atención</div>
            </a>
        @endif

        <a href="{{ route('agenda') }}" class="dash-card">
            <div class="dash-card-top"><span class="dash-icon">🕒</span></div>
            <div class="dash-title">Ver agenda de hoy</div>
        </a>
    </div>

    {{-- Módulos del sistema con contadores --}}
    <h2 class="dash-section-title">Módulos del sistema</h2>
    <div class="dash-grid-3">
        <a href="{{ route('pacientes.index') }}" class="dash-card">
            <div class="dash-card-top">
                <span class="dash-icon">👥</span>
                <span class="dash-count">{{ $totalPacientes }}</span>
            </div>
            <div class="dash-title">Pacientes</div>
            <div class="dash-sub">Registro e historial de pacientes</div>
            <span class="dash-arrow">→</span>
        </a>

        @if ($esAdmin)
            <a href="{{ route('personal-medico.index') }}" class="dash-card">
                <div class="dash-card-top">
                    <span class="dash-icon">🩺</span>
                    <span class="dash-count">{{ $totalMedicos }}</span>
                </div>
                <div class="dash-title">Personal médico</div>
                <div class="dash-sub">Profesionales y especialidades</div>
                <span class="dash-arrow">→</span>
            </a>

            <a href="{{ route('usuarios.index') }}" class="dash-card">
                <div class="dash-card-top">
                    <span class="dash-icon">🔐</span>
                    <span class="dash-count">{{ $totalUsuarios }}</span>
                </div>
                <div class="dash-title">Usuarios</div>
                <div class="dash-sub">Cuentas y roles del sistema</div>
                <span class="dash-arrow">→</span>
            </a>
        @endif

        <a href="{{ route('citas.index') }}" class="dash-card">
            <div class="dash-card-top">
                <span class="dash-icon">📅</span>
                <span class="dash-count">{{ $totalCitas }}</span>
            </div>
            <div class="dash-title">Citas</div>
            <div class="dash-sub">Programación y estados</div>
            <span class="dash-arrow">→</span>
        </a>

        <a href="{{ route('agenda') }}" class="dash-card">
            <div class="dash-card-top">
                <span class="dash-icon">🕒</span>
                <span class="dash-count">{{ $citasHoy }}</span>
            </div>
            <div class="dash-title">Agenda del día</div>
            <div class="dash-sub">Turnos activos para hoy</div>
            <span class="dash-arrow">→</span>
        </a>

        <a href="{{ route('atenciones.index') }}" class="dash-card">
            <div class="dash-card-top">
                <span class="dash-icon">📋</span>
                <span class="dash-count">{{ $totalAtenciones }}</span>
            </div>
            <div class="dash-title">Atenciones</div>
            <div class="dash-sub">Diagnósticos y tratamientos</div>
            <span class="dash-arrow">→</span>
        </a>
    </div>
@endsection