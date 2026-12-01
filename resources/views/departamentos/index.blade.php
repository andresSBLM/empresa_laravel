<x-layauts.app titulo="Listado de departamentos">
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Denominación</th>
            </tr>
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
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layauts.app>
