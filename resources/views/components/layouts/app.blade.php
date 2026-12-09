@props(['titulo' => 'Empresa'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body class="bg-gray-100">
    <main class="container mx-auto p-4">
        <h1 class="text-2xl font-bold py-4">{{ $titulo }}</h1>
        {{ $slot }}
    </main>
</body>
</html>
