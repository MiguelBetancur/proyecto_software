@extends('layouts.panel')

@section('titulo', 'Nuevo mandado')

@section('panel')

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">NUEVA SOLICITUD</span>
        <h1>Nuevo mandado</h1>
        <p>Cuéntanos qué necesitas. Podrás revisar los datos antes de confirmar.</p>
    </div>
</div>

<div class="card formulario-mandado">

    <form action="{{ route('mandados.confirmar') }}" method="POST">

        @csrf

        <div class="form-group">
            <label for="tipo_mandado_id" class="form-label">Tipo de mandado</label>
            <select name="tipo_mandado_id" id="tipo_mandado_id" class="form-control" required>
                <option value="">Selecciona un tipo</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id }}" @selected(old('tipo_mandado_id') == $tipo->id)>
                        {{ $tipo->nombre }}
                    </option>
                @endforeach
            </select>
            @error('tipo_mandado_id')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        @foreach(['origen_id' => 'Origen', 'destino_id' => 'Destino'] as $campo => $etiqueta)
            <div class="form-group">
                <label for="{{ $campo }}" class="form-label">{{ $etiqueta }}</label>
                <select name="{{ $campo }}" id="{{ $campo }}" class="form-control" required>
                    <option value="">Selecciona una ubicación</option>
                    @foreach($ubicaciones as $ubicacion)
                        <option value="{{ $ubicacion->id }}" @selected(old($campo) == $ubicacion->id)>
                            {{ $ubicacion->nombre }} ({{ $ubicacion->direccion }})
                        </option>
                    @endforeach
                </select>
                @error($campo)
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        @endforeach

        <div class="form-group">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion"
                      id="descripcion"
                      class="form-control"
                      rows="4"
                      maxlength="500"
                      placeholder="Entre 10 y 500 caracteres"
                      required>{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Continuar
            <i class="bi bi-arrow-right"></i>
        </button>

    </form>

</div>

@endsection
