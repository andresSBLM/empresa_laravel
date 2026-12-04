<x-layouts.app titulo="Listado de empleados">
    <table border="1">
        <thead>
            <th>Número</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Departamento</th>
            <th colspan="2">Acciones</th>
        </thead>
        <tbody>
            @foreach ($empleados as $empleado)
                <tr>
                    <td>{{ $empleado->numero }}</td>
                    <td>{{ $empleado->nombre }}</td>
                    <td>{{ $empleado->apellidos }}</td>
                    <td>
                        <a href="/departamentos/{{ $empleado->departamento_id }}">
                            {{ $empleado->denominacion }}
                        </a>
                    </td>
                    <td>
                        <form action="/empleados/{{ $empleado->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a href="/empleados/{{ $empleado->id }}/edit">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a class="rounded-xl bg-blue-500 text-white px-2 py-1 mt-4 inline-block"
     href="/empleados/create">Crear nuevo empleado</a>
</x-layouts.app>
