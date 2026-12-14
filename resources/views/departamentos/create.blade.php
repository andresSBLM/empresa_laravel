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
        <label for="codigo">Código</label>
        <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}">
        @error('codigo')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <label for="denominacion">Denominación</label>
        <input type="text" name="denominacion" id="denominacion" value="{{ old('denominacion') }}">
        @error('denominacion')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <button type="submit">Crear departamento</button>
    </form>
</x-layouts.app>
