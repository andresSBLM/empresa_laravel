<x-layouts.app titulo="Crear departamento">
    <form action="/departamentos" method="post">
        @csrf
        <label for="codigo">Código</label>
        <input type="text" name="codigo" id="codigo">
        <label for="denominacion">Denominación</label>
        <input type="text" name="denominacion" id="denominacion">
        <button type="submit">Crear departamento</button>
    </form>
</x-layouts.app>
