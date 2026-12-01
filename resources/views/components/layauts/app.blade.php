@props(['titulo' => "Empresa"])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $titulo }}</title>
</head>
<body>
    <h1>Vista de los departamentos</h1>
    {{ $slot }}
    <h2>Este es el pie</h2>
</body>
</html>
