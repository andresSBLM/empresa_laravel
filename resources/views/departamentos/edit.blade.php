<x-layouts.app>
    <form action="{{ route('departamentos.update', $departamento->id) }}" method="post">
        @csrf
        @method('PUT')
        <label class="floating-label" for="codigo">
            <span class="label">Código</span>
            <input class="input w-24" type="text" name="codigo" id="codigo"
            value="{{ old('codigo',  $departamento->codigo) }}">
        </label>
        @error('codigo')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <label class="floating-label" for="denominacion">
            <span class="label">Denominación</span>
            <input class="input" type="text" name="denominacion" id="denominacion"
                value="{{ old('denominacion', $departamento->denominacion) }}">
        </label>
        @error('denominacion')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <button  class="btn btn-sm btn-primary" type="submit">Actualizar</button>
        <a  class="btn btn-sm btn-secondary" href="{{ route('departamentos.index') }}">Volver</a>
    </form>
</x-layouts.app>
