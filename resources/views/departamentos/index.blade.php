<x-layouts.app titulo="Listado de departamentos" cabecera="Otra cosa">
    <table class="table">
        <thead>
            <th>Código</th>
            <th>Denominación</th>
            <th colspan="3">Acciones</th>
        </thead>
        <tbody>
            @foreach ($departamentos as $departamento)
                <tr>
                    <td>{{ $departamento->codigo }}</td>
                    <td>{{ $departamento->denominacion }}</td>
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route('departamentos.show', $departamento->id) }}">Ver</a>
                    </td>
                    <td>
                        <form action="{{ route('departamentos.destroy', $departamento->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-error" type="submit">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route('departamentos.edit', $departamento->id) }}">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a class="btn btn-sm btn-primary" href="{{ route('departamentos.create') }}">Crear nuevo departamento</a>
</x-layouts.app>
