<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departamentos = DB::select('SELECT * FROM departamentos ORDER BY codigo');
        return view('departamentos.index', [
            'departamentos' => $departamentos,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departamentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|digits:2|unique:departamentos,codigo',
            'denominacion' => 'required|max:255',
        ]);

        DB::insert('INSERT INTO departamentos (codigo, denominacion)
                VALUES (?, ?)', [
            $validated['codigo'],
            $validated['denominacion'],
        ]);

        session()->flash('success', 'Departamento creado correctamente.');
        return redirect()->route('departamentos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $departamentos = DB::select('SELECT * FROM departamentos WHERE id = ?', [$id]);
        abort_if(count($departamentos) === 0, 404);
        $departamento = $departamentos[0];
        return view('departamentos.show', [
            'departamento' => $departamento,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $departamentos = DB::select('SELECT * FROM departamentos WHERE id = ?', [$id]);
        abort_if(count($departamentos) === 0, 404);
        $departamento = $departamentos[0];
        return view('departamentos.edit', [
            'departamento' => $departamento,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::delete('DELETE FROM departamentos WHERE id = ?', [$id]);
        return redirect()->route('departamentos.index');
    }
}
