<x-layouts.app titulo="Crear departamento">
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/departamentos" method="post">
        @csrf
        <label for="codigo">Código</label>
        <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}"><br>
        @error('codigo')
            <p class="error">{{ $message }}</p><br>
        @enderror
        <label for="denominacion">Denominación</label>
        <input type="text" name="denominacion" id="denominacion" value="{{ old('denominacion') }}"><br>
        @error('denominacion')
            <p class="error">{{ $message }}</p><br>
        @enderror
        <button type="submit">Crear departamento</button>
    </form>
</x-layouts.app>
