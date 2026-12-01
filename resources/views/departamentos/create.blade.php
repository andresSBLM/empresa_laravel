@php
    $titulo = "Crear Departamento";
@endphp
{{-- Comentarios en blade --}}
<x-layauts.app :titulo="$titulo">
    <form action="/departamentos" method="post">
        @csrf
        <label for="codigo" name="codigo">Código</label>
        <input type="text" name="codigo" id="codigo">
        <label for="denominacion" name="denominacion">Denominación</label>
        <input type="text" name="denominacion" id="denominacion">
        <button type="submit">Crear departamento</button>
    </form>
</x-layauts.app>
