<?php

namespace App\Http\Controllers;

use App\Models\TipoMandado;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * SCRUM-21: solicitud de mandados del cliente.
 */
class MandadoController extends Controller
{
    public function create()
    {
        return view('mandados.create', [
            'tipos'       => TipoMandado::where('activo', true)->orderBy('nombre')->get(),
            'ubicaciones' => Ubicacion::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function confirmar(Request $request)
    {
        $this->validarSolicitud($request);

        return back()->withInput();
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
