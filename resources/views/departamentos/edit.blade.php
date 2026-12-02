<x-layauts.app>
    <h1>Editar Departamento</h1>
    <form action="/departamentos/{{ $departamento->id }}" method="POST">
        @csrf
        @method('PUT')
        <label for="codigo">Código:</label>
        <input type="text" name="codigo" id="codigo" value="{{ $departamento->codigo }}">
        <label for="denominacion">Denominación:</label>
        <input type="text" name="denominacion" id="denominacion" value="{{ $departamento->denominacion }}">
        <button type="submit">Actualizar</button>
    </form>
</x-layauts.app>
