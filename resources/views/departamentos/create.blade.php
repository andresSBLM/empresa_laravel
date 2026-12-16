<x-layouts.app titulo="Crear departamento">
    @if ($errors->any())
        <div>
            <p>Se han producido errores en el formulario:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('departamentos.store') }}" method="post">
        @csrf
        <label class="floating-label " for="codigo">
            <span class="label">Código</span>
            <input class="input w-24" type="text" name="codigo" id="codigo" value="{{ old('codigo') }}">
        </label>
        @error('codigo')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <label class="floating-label" for="denominacion">
            <span class="label">Denominación</span>
            <input class="input" type="text" name="denominacion" id="denominacion" value="{{ old('denominacion') }}">
        </label>
        @error('denominacion')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <button class="btn bt-sm btn-primary" type="submit">Crear departamento</button>
        <a  class="btn btn-sm btn-secondary" href="{{ route('departamentos.index') }}">Volver</a>
    </form>
</x-layouts.app>
