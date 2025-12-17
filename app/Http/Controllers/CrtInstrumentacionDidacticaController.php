<?php

namespace App\Http\Controllers;

use App\Models\crt_instrumentacion_didactica;
use Illuminate\Http\Request;

class CrtInstrumentacionDidacticaController extends Controller
{
    public function index()
    {
        $items = crt_instrumentacion_didactica::all();
        return view('crt_instrumentacion_didactica.index', compact('items'));
    }

    public function create()
    {
        return view('crt_instrumentacion_didactica.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'periodo' => 'required|max:10',
            'materia' => 'required|max:10',
            'grupo' => 'required|max:5',
            'actividades_aprendizaje' => 'required|max:250',
            'actividades_ensenanza' => 'required|max:250',
            'desarrollo_competencias' => 'required|max:250',
            'horas' => 'required|integer',
            'no_de_unidad' => 'required|integer',
            'rfc' => 'required|max:15',
            'actividades_aprendizaje1' => 'required',
            'actividades_ensenanza1' => 'required',
            'desarrollo_competencias1' => 'required',
        ]);

        crt_instrumentacion_didactica::create($request->all());

        return redirect()->route('instrumentacion.index')
            ->with('success', 'Registro creado correctamente.');
    }

    public function show($id)
    {
        $item = crt_instrumentacion_didactica::findOrFail($id);
        return view('crt_instrumentacion_didactica.show', compact('item'));
    }

    public function edit($id)
    {
        $item = crt_instrumentacion_didactica::findOrFail($id);
        return view('crt_instrumentacion_didactica.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = crt_instrumentacion_didactica::findOrFail($id);

        $item->update($request->all());

        return redirect()->route('instrumentacion.index')
            ->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        crt_instrumentacion_didactica::destroy($id);

        return redirect()->route('instrumentacion.index')
            ->with('success', 'Registro eliminado.');
    }
}
