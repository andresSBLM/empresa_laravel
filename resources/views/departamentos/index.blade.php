<x-layouts.app titulo="Listado de departamentos" cabecera="Otra cosa">
    <table>
        <thead>
            <th>Código</th>
            <th>Denominación</th>
            <th colspan="2">Acciones</th>
        </thead>
        <tbody>
            @foreach ($departamentos as $departamento)
                <tr>
                    <td>{{ $departamento->codigo }}</td>
                    <td>{{ $departamento->denominacion }}</td>
                    <td>
                        <form action="/departamentos/{{ $departamento->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a href="/departamentos/{{ $departamento->id }}/edit">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="/departamentos/create">Crear nuevo departamento</a>
</x-layouts.app>
