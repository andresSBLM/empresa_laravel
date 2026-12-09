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

    $errores = [];

    if (empty($codigo)) {
        $errores['codigo'] = 'El código es obligatorio.';
    } else if (mb_strlen($codigo) !== 2 || !ctype_digit($codigo)) {
        $errores['codigo'] = 'El código debe tener 2 dígitos.';
    } else {
        $departamentos = DB::select('SELECT * FROM departamentos WHERE codigo = ?', [$codigo]);
        if (count($departamentos) > 0) {
            $errores['codigo'] = 'El código ya existe.';
        }
    }

    if (empty($denominacion)) {
        $errores['denominacion'] = 'La denominación es obligatoria.';
    } else if (mb_strlen($denominacion) > 255) {
        $errores['denominacion'] = 'La denominación no puede tener más de 255 caracteres.';
    }

    if (!empty($errores)) {
        return redirect()->back()
            ->withInput()
            ->withErrors($errores);
    }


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

    $errores = [];

    if (empty($codigo)) {
        $errores['codigo'] = 'El código es obligatorio.';
    } else if (mb_strlen($codigo) !== 2 || !ctype_digit($codigo)) {
        $errores['codigo'] = 'El código debe tener 2 dígitos.';
    } else {
        $departamentos = DB::select('SELECT * FROM departamentos WHERE codigo = ? AND id != ?', [$codigo, $id]);
        if (count($departamentos) > 0) {
            $errores['codigo'] = 'Ya existe otro departamento con ese código.';
        }
    }

    if (empty($denominacion)) {
        $errores['denominacion'] = 'La denominación es obligatoria.';
    } else if (mb_strlen($denominacion) > 255) {
        $errores['denominacion'] = 'La denominación no puede tener más de 255 caracteres.';
    }

    if (!empty($errores)) {
        return redirect()->back()
            ->withInput()
            ->withErrors($errores);
    }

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
