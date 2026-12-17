<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();
        $buscar = trim((string) $request->input('buscar', ''));

        $query = Atencion::query()
            ->with(['cita.paciente', 'cita.personalMedico'])
            ->latest();

        // Si es personal médico, solo ve las atenciones de sus propias citas
        if ($usuario->tieneRol('personal_medico')) {
            $medicoId = $usuario->personalMedico?->id ?? 0;
            $query->whereHas('cita', fn ($q) => $q->where('personal_medico_id', $medicoId));
        }

        if ($buscar !== '') {
            $query->where(function ($q) use ($buscar) {
                $q->where('diagnostico', 'ilike', "%{$buscar}%")
                  ->orWhereHas('cita.paciente', function ($qp) use ($buscar) {
                      $qp->where('apellidos', 'ilike', "%{$buscar}%")
                         ->orWhere('nombres', 'ilike', "%{$buscar}%")
                         ->orWhere('dni', 'like', "%{$buscar}%");
                  });
            });
        }

        $atenciones = $query->paginate(10)->withQueryString();

        return view('atenciones.index', compact('atenciones', 'buscar'));
    }

    public function create(Request $request)
    {
        $usuario = $request->user();

        // Solo citas pendientes o confirmadas que aún no tengan atención
        $citasQuery = Cita::query()
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->doesntHave('atencion')
            ->with(['paciente', 'personalMedico'])
            ->orderBy('fecha_hora');

        if ($usuario->tieneRol('personal_medico')) {
            $medicoId = $usuario->personalMedico?->id ?? 0;
            $citasQuery->where('personal_medico_id', $medicoId);
        }

        $citas = $citasQuery->get();
        $citaSeleccionada = $request->integer('cita');

        return view('atenciones.create', compact('citas', 'citaSeleccionada'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cita_id'       => ['required', 'integer', 'exists:citas,id', 'unique:atenciones,cita_id'],
            'diagnostico'   => ['required', 'string', 'max:255'],
            'tratamiento'   => ['required', 'string', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ], [
            'cita_id.required'     => 'Selecciona la cita que se está atendiendo.',
            'cita_id.unique'       => 'Esta cita ya tiene una atención registrada.',
            'diagnostico.required' => 'Ingresa el diagnóstico clínico.',
            'tratamiento.required' => 'Ingresa el tratamiento indicado.',
        ]);

        $cita = Cita::findOrFail($datos['cita_id']);
        $usuario = $request->user();

        // Verificar que si es médico, la cita le pertenezca
        if ($usuario->tieneRol('personal_medico')
            && (int) $usuario->personalMedico?->id !== (int) $cita->personal_medico_id) {
            abort(403, 'No puedes registrar atención para una cita de otro profesional.');
        }

        if ($cita->estado === 'cancelada') {
            return back()->withInput()->with('error', 'No se puede atender una cita cancelada.');
        }

        $atencion = DB::transaction(function () use ($datos, $cita) {
            $nueva = Atencion::create($datos);
            $cita->update(['estado' => 'atendida']);
            return $nueva;
        });

        return redirect()->route('atenciones.show', $atencion)
            ->with('ok', 'Atención registrada y cita marcada como atendida.');
    }

    public function show(Request $request, Atencion $atencion)
    {
        $atencion->load(['cita.paciente', 'cita.personalMedico']);
        $usuario = $request->user();

        if ($usuario->tieneRol('personal_medico')
            && (int) $usuario->personalMedico?->id !== (int) $atencion->cita->personal_medico_id) {
            abort(403, 'Esta atención no pertenece a tu agenda.');
        }

        return view('atenciones.show', compact('atencion'));
    }
}