<?php

use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/hola', function () {
//     return view('hola');
// });

Route::view('/hola', 'hola');

Route::get('/saludo', function () {
    $nombre = request('nombre');
    return "Hola, $nombre.";
});

Route::get('/misaludo/{nombre}/{apellidos?}', function ($nombre, $apellidos = 'López') {
    // return view('misaludo', compact('nombre', 'apellidos'));
    return view('misaludo', [
        'nombre' => $nombre,
        'apellidos' => $apellidos,
    ]);
});

Route::get('/departamentos', function () {
    $departamentos = DB::select('SELECT * FROM departamentos ORDER BY codigo');
    return view('departamentos.index', [
        'departamentos' => $departamentos,
    ]);
});

Route::get('/departamentos/create', function () {
    return view('departamentos.create');
});

Route::post('/departamentos', function () {
    $codigo = request('codigo');
    $denominacion = request('denominacion');

    DB::insert('INSERT INTO departamentos (codigo, denominacion)
                VALUES (?, ?)', [
        $codigo,
        $denominacion,
    ]);

    return redirect('/departamentos');
});

Route::delete('/departamentos/{id}', function ($id) {
    DB::delete('DELETE FROM departamentos WHERE id = ?', [$id]);
    return redirect('/departamentos');
});

Route::get('/departamentos/{id}/edit', function ($id) {
    $departamentos = DB::select('SELECT * FROM departamentos WHERE id = ?', [$id]);
    if (count($departamentos) === 0) {
        abort(404);
    }
    $departamento = $departamentos[0];
    return view('departamentos.edit', [
        'departamento' => $departamento,
    ]);
});

Route::put('/departamentos/{id}', function ($id) {
    $codigo = request('codigo');
    $denominacion = request('denominacion');

    DB::update('UPDATE departamentos
                   SET codigo = ?,
                       denominacion = ?
                 WHERE id = ?', [
        $codigo,
        $denominacion,
        $id,
    ]);

    return redirect('/departamentos');
});

Route::get('/empleados', function () {
    $empleados = DB::select('SELECT empleados.*, codigo, denominacion
                               FROM empleados JOIN departamentos
                                 ON empleados.departamento_id = departamentos.id
                           ORDER BY numero');
    return view('empleados.index', [
        'empleados' => $empleados,
    ]);
});
