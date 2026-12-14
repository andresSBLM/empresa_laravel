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
                        <form action="{{ route('departamentos.destroy', $departamento->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('departamentos.edit', $departamento->id) }}">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('departamentos.create') }}">Crear nuevo departamento</a>
</x-layouts.app>
