<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        return view('empleados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_documento' => 'required|unique:empleados',
            'nombres_apellidos' => 'required|string'
        ]);
        Empleado::create($request->all());
        return redirect()->route('empleados.index')->with('success', 'Empleado creado');
    }

    public function show(Empleado $empleado)
    {
        $pdf = Pdf::loadView('empleados.pdf', compact('empleado'));
        return $pdf->download('empleado_' . $empleado->id . '.pdf');
    }

    public function edit(Empleado $empleado)
    {
        return view('empleados.edit', compact('empleado'));
    }

    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'numero_documento' => 'required|unique:empleados,numero_documento,' . $empleado->id,
            'nombres_apellidos' => 'required|string'
        ]);
        $empleado->update($request->all());
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado');
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();
        return redirect()->route('empleados.index')->with('success', 'Empleado eliminado');
    }
}