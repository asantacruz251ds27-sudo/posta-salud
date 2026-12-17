<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\PersonalMedico;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validamos los filtros opcionales que vienen por la URL (?fecha=...&medico=...)
        $request->validate([
            'fecha'  => ['nullable', 'date_format:Y-m-d'],
            'medico' => ['nullable', 'integer'],
        ]);

        $usuario  = $request->user();
        $esMedico = $usuario->tieneRol('personal_medico');

        // 2. Si no viene fecha en la URL, usamos la fecha de hoy
        $dia = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        // 3. Si es médico, forzamos su propia ficha; si es admin/recepción, buscamos el elegido o el primero activo
        $medicos = PersonalMedico::activos()->orderBy('apellidos')->get();
        $medico = $esMedico
            ? $usuario->personalMedico
            : ($medicos->firstWhere('id', $request->integer('medico'))
                ?? $medicos->first());

        // Si un médico no tiene ficha vinculada en personal_medico, bloqueamos con 403
        abort_if(! $medico, 403,
            'Tu cuenta no está vinculada a una ficha de personal médico. Pide al administrador que la vincule.');

        // 4. Traemos las citas no canceladas de ese médico en ese día y las indexamos por hora ('08:00', '08:30'...)
        $citas = Cita::query()
            ->where('personal_medico_id', $medico->id)
            ->delDia($dia)
            ->where('estado', '!=', 'cancelada')
            ->with('paciente')
            ->get()
            ->keyBy(fn ($cita) => $cita->fecha_hora->format('H:i'));

        return view('agenda.index', [
            'dia'       => $dia,
            'anterior'  => $dia->copy()->subDay(),
            'siguiente' => $dia->copy()->addDay(),
            'medico'    => $medico,
            'medicos'   => $medicos,
            'esMedico'  => $esMedico,
            'turnos'    => Cita::turnos(),
            'citas'     => $citas,
        ]);
    }
}