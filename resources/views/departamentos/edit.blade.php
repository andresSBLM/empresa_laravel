<x-layouts.app>
    <h1>Editar departamento</h1>
    <form action="{{ route('departamentos.update', $departamento->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="codigo">Código:</label>
        <input type="text" name="codigo" id="codigo"
            value="{{ old('codigo',  $departamento->codigo) }}">
        @error('codigo')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <label for="denominacion">Denominación:</label>
        <input type="text" name="denominacion" id="denominacion"
            value="{{ old('denominacion', $departamento->denominacion) }}">
        @error('denominacion')
            <p>{{ $message }}</p>
        @enderror
        <br>
        <button type="submit">Actualizar</button>
    </form>
</x-layouts.app>
