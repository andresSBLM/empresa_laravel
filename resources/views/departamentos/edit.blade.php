<x-layouts.app>
    <h1>Editar departamento</h1>
    <form action="/departamentos/{{ $departamento->id }}" method="post">
        @csrf
        @method('PUT')
        <label for="codigo">Código:</label>
        <input type="text" name="codigo" id="codigo" value="{{ $departamento->codigo }}">
        <br>
        <label for="denominacion">Denominación:</label>
        <input type="text" name="denominacion" id="denominacion" value="{{ $departamento->denominacion }}">
        <br>
        <button type="submit">Actualizar</button>
    </form>
</x-layouts.app>
