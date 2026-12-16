<x-layouts.app titulo="Detalles del departamento">
    <p><strong>Código:</strong> {{ $departamento->codigo }}</p>
    <p><strong>Denominación:</strong> {{ $departamento->denominacion }}</p>
    <a class="btn btn-sm btn-secondary" href="{{ route('departamentos.index') }}">Volver</a>
</x-layouts.app>
