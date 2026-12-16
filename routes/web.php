<?php

use App\Http\Controllers\DepartamentoController;
use Illuminate\Http\Request;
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




Route::resource('departamentos', DepartamentoController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy', 'show']);

// Route::get('/departamentos', [DepartamentoController::class, 'index'])
//     ->name('departamentos.index');

// Route::get('/departamentos/create', [DepartamentoController::class, 'create'])
//     ->name('departamentos.create');

// Route::post('/departamentos', [DepartamentoController::class, 'store'])
//     ->name('departamentos.store');

// Route::delete('/departamentos/{id}', [DepartamentoController::class, 'destroy'])
//     ->name('departamentos.destroy');

// Route::get('/departamentos/{id}/edit', [DepartamentoController::class, 'edit'])
//     ->name('departamentos.edit');

// Route::put('/departamentos/{id}', [DepartamentoController::class, 'update'])
//     ->name('departamentos.update');




Route::get('/empleados', function () {
    $empleados = DB::select('SELECT empleados.*, codigo, denominacion
                            FROM empleados JOIN departamentos
                            ON empleados.departamento_id = departamentos.id
                            ORDER BY numero');
    return view('empleados.index', [
        'empleados' => $empleados,
    ]);
})->name('empleados.index');
