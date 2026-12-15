<?php

namespace App\Http\Controllers;

use App\Exceptions\TransicionInvalidaException;
use App\Models\Mandado;
use App\Models\TipoMandado;
use App\Models\Ubicacion;
use App\Services\AsignacionRobotService;
use App\Services\EstadoMandadoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * SCRUM-21 a SCRUM-24: solicitar, listar, ver y cancelar los mandados del cliente.
 */
class MandadoController extends Controller
{
    /** SCRUM-24: "Mis mandados", solo los del usuario. */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        // Un estado que no existe se ignora y se muestran todos.
        if (!is_string($estado) || !isset(EstadoMandadoService::NOMBRES[$estado])) {
            $estado = null;
        }

        $mandados = $request->user()
            ->mandados()
            ->with('tipo')
            ->when($estado, fn ($consulta) => $consulta->where('estado', $estado))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('mandados.index', [
            'mandados' => $mandados,
            'estado'   => $estado,
            'estados'  => EstadoMandadoService::NOMBRES,
        ]);
    }

    public function create()
    {
        return view('mandados.create', [
            'tipos'       => TipoMandado::where('activo', true)->orderBy('nombre')->get(),
            'ubicaciones' => Ubicacion::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    /** Muestra el resumen. Todavía no se crea nada. */
    public function confirmar(Request $request)
    {
        $datos = $this->validarSolicitud($request);

        return view('mandados.confirmar', [
            'datos'   => $datos,
            'tipo'    => TipoMandado::find($datos['tipo_mandado_id']),
            'origen'  => Ubicacion::find($datos['origen_id']),
            'destino' => Ubicacion::find($datos['destino_id']),
        ]);
    }

    /** Crea el mandado confirmado y le intenta asignar un robot. */
    public function store(Request $request, EstadoMandadoService $estados, AsignacionRobotService $robots)
    {
        // "Corregir" devuelve al formulario con lo que ya había escrito.
        if ($request->has('corregir')) {
            return redirect()->route('mandados.create')->withInput();
        }

        $datos = $this->validarSolicitud($request);

        $mandado = DB::transaction(function () use ($request, $datos, $estados) {
            $mandado = Mandado::create($datos + [
                'user_id'       => $request->user()->id,
                'confirmado_en' => now(),
            ]);
            $estados->registrarCreacion($mandado, $request->user());

            return $mandado;
        });

        $robot = $robots->asignar($mandado);

        return redirect()->route('mandados.show', $mandado)->with(
            $robot ? 'exito' : 'aviso',
            $robot
                ? "Mandado #{$mandado->id} creado. Robot {$robot->nombre} asignado."
                : AsignacionRobotService::MENSAJE_ESPERA
        );
    }

    /** SCRUM-23: detalle de un mandado propio. */
    public function show(Request $request, Mandado $mandado, EstadoMandadoService $estados)
    {
        $this->verificarDueno($request, $mandado);

        $mandado->load(['tipo', 'origen', 'destino']);

        return view('mandados.show', [
            'mandado'       => $mandado,
            'puedeCancelar' => $estados->puedeCambiar($mandado, 'CANCELADO'),
        ]);
    }

    /** SCRUM-22: cancelación. El servicio libera el robot y notifica. */
    public function cancelar(Request $request, Mandado $mandado, EstadoMandadoService $estados)
    {
        $this->verificarDueno($request, $mandado);

        $datos = $request->validate(
            ['motivo' => ['nullable', 'string', 'max:255']],
            ['motivo.max' => 'El motivo no puede superar los :max caracteres.']
        );

        try {
            $estados->cambiarEstado($mandado, 'CANCELADO', $request->user(), $datos['motivo'] ?? null);
        } catch (TransicionInvalidaException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('mandados.show', $mandado)->with('exito', 'Mandado cancelado.');
    }

    private function verificarDueno(Request $request, Mandado $mandado): void
    {
        abort_unless($mandado->user_id === $request->user()->id, 403, 'Acceso denegado.');
    }

    /** Valida los datos de una solicitud y los devuelve. */
    private function validarSolicitud(Request $request): array
    {
        // El navegador envía los saltos de línea como \r\n y contarían doble.
        if (is_string($request->input('descripcion'))) {
            $request->merge([
                'descripcion' => str_replace("\r\n", "\n", $request->input('descripcion')),
            ]);
        }

        $ubicacionActiva = Rule::exists('ubicaciones', 'id')->where('activo', true);

        $validador = Validator::make($request->all(), [
            'tipo_mandado_id' => ['required', Rule::exists('tipos_mandado', 'id')->where('activo', true)],
            'origen_id'       => ['required', $ubicacionActiva],
            'destino_id'      => ['required', $ubicacionActiva],
            'descripcion'     => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'tipo_mandado_id.required' => 'Selecciona el tipo de mandado.',
            'tipo_mandado_id.exists'   => 'El tipo de mandado no está disponible.',
            'origen_id.required'       => 'Selecciona el origen.',
            'origen_id.exists'         => 'El origen no está disponible.',
            'destino_id.required'      => 'Selecciona el destino.',
            'destino_id.exists'        => 'El destino no está disponible.',
            'descripcion.required'     => 'Describe lo que necesitas.',
            'descripcion.min'          => 'La descripción debe tener al menos :min caracteres.',
            'descripcion.max'          => 'La descripción no puede superar los :max caracteres.',
        ]);

        $validador->after(function ($validador) use ($request) {
            $tipo = TipoMandado::find($request->input('tipo_mandado_id'));
            $origen = $request->input('origen_id');

            if ($tipo?->requiere_traslado && $origen && $origen == $request->input('destino_id')) {
                $validador->errors()->add(
                    'destino_id',
                    'El destino debe ser diferente del origen para este tipo de mandado.'
                );
            }
        });

        return $validador->validate();
    }
}
