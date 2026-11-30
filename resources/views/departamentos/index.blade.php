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
            </tr>
        @endforeach
    </tbody>
</table>
