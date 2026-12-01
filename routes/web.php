<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/hola', function() {
//    return view('hola');
//});

Route::view('/hola', 'hola');

Route::get('/saludo', function () {
    $nombre = request('nombre');
    return "Hola, $nombre";
});

Route::get('/misaludo/{nombre}/{apellidos}', function ($nombre, $apellidos = '') {
    //return view('misaludo, compact('nombre', 'apellidos'))
    return view('misaludo', [
        'nombre' => $nombre,
        'apellidos' => $apellidos
    ]);
});

Route::get('/departamentos', function() {
    $departamentos = DB::select('SELECT * FROM departamentos');
    return view('departamentos.index', [
        'departamentos' => $departamentos
    ]);
});

Route::get('/departamentos/create', function() {
    return view('departamentos.create');
});
