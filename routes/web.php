<?php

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

Route::get('/departamentos', function () {
    $departamentos = DB::select('SELECT * FROM departamentos ORDER BY codigo');
    return view('departamentos.index', [
        'departamentos' => $departamentos,
    ]);
})->name('departamentos.index');

Route::get('/departamentos/create', function () {
    return view('departamentos.create');
})->name('departamentos.create');

Route::post('/departamentos', function (Request $request) {
    $validated = $request->validate([
        'codigo' => 'required|digits:2|unique:departamentos,codigo',
        'denominacion' => 'required|max:255',
    ]);

    DB::insert('INSERT INTO departamentos (codigo, denominacion)
                VALUES (?, ?)', [
        $validated['codigo'],
        $validated['denominacion'],
    ]);

    return redirect()->route('departamentos.index');
})->name('departamentos.store');

Route::delete('/departamentos/{id}', function ($id) {
    DB::delete('DELETE FROM departamentos WHERE id = ?', [$id]);
    return redirect()->route('departamentos.index');
})->name('departamentos.destroy');

Route::get('/departamentos/{id}/edit', function ($id) {
    $departamentos = DB::select('SELECT * FROM departamentos WHERE id = ?', [$id]);
    if (count($departamentos) === 0) {
        abort(404);
    }
    $departamento = $departamentos[0];
    return view('departamentos.edit', [
        'departamento' => $departamento,
    ]);
})->name('departamentos.edit');

Route::put('/departamentos/{id}', function ($id) {
    $validated = request()->validate([
        'codigo' => 'required|digits:2|unique:departamentos,codigo,' . $id,
        'denominacion' => 'required|max:255',
    ]);

    DB::update('UPDATE departamentos
                SET codigo = ?,
                    denominacion = ?
                WHERE id = ?', [
        $validated['codigo'],
        $validated['denominacion'],
        $id,
    ]);

    return redirect()->route('departamentos.index');
})->name('departamentos.update');

Route::get('/empleados', function () {
    $empleados = DB::select('SELECT empleados.*, codigo, denominacion
                            FROM empleados JOIN departamentos
                            ON empleados.departamento_id = departamentos.id
                            ORDER BY numero');
    return view('empleados.index', [
        'empleados' => $empleados,
    ]);
})->name('empleados.index');
