<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CrtInstrumentacionDidacticaResource;
use App\Models\crt_instrumentacion_didactica;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class CrtInstrumentacionDidacticaController extends Controller
{
    public function index(Request $request)
    {
        $query = crt_instrumentacion_didactica::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('periodo', 'like', "%{$search}%")
                  ->orWhere('materia', 'like', "%{$search}%")
                  ->orWhere('grupo', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%");
        }

        $perPage = $request->get('per_page', 10);
        $instrumentaciones = $query->paginate($perPage);

        return CrtInstrumentacionDidacticaResource::collection($instrumentaciones);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'periodo' => 'required|string|max:10',
            'materia' => 'required|string|max:10',
            'grupo' => 'required|string|max:5',
            'actividades_aprendizaje' => 'required|string|max:250',
            'actividades_ensenanza' => 'required|string|max:250',
            'desarrollo_competencias' => 'required|string|max:250',
            'horas' => 'required|integer',
            'no_de_unidad' => 'required|integer',
            'rfc' => 'required|string|max:15',
            'actividades_aprendizaje1' => 'nullable|string',
            'actividades_ensenanza1' => 'nullable|string',
            'desarrollo_competencias1' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $instrumentacion = crt_instrumentacion_didactica::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Instrumentación creada correctamente',
            'data' => new CrtInstrumentacionDidacticaResource($instrumentacion),
        ], Response::HTTP_CREATED);
    }

    public function show(int $id)
    {
        $instrumentacion = crt_instrumentacion_didactica::find($id);

        if (!$instrumentacion) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
            ], Response::HTTP_NOT_FOUND);
        }

        return new CrtInstrumentacionDidacticaResource($instrumentacion);
    }

    public function update(Request $request, int $id)
    {
        $instrumentacion = crt_instrumentacion_didactica::find($id);

        if (!$instrumentacion) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'periodo' => 'sometimes|string|max:10',
            'materia' => 'sometimes|string|max:10',
            'grupo' => 'sometimes|string|max:5',
            'actividades_aprendizaje' => 'sometimes|string|max:250',
            'actividades_ensenanza' => 'sometimes|string|max:250',
            'desarrollo_competencias' => 'sometimes|string|max:250',
            'horas' => 'sometimes|integer',
            'no_de_unidad' => 'sometimes|integer',
            'rfc' => 'sometimes|string|max:15',
            'actividades_aprendizaje1' => 'nullable|string',
            'actividades_ensenanza1' => 'nullable|string',
            'desarrollo_competencias1' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $instrumentacion->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Instrumentación actualizada correctamente',
            'data' => new CrtInstrumentacionDidacticaResource($instrumentacion),
        ]);
    }

    public function destroy(int $id)
    {
        $instrumentacion = crt_instrumentacion_didactica::find($id);

        if (!$instrumentacion) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
            ], Response::HTTP_NOT_FOUND);
        }

        $instrumentacion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Instrumentación eliminada correctamente',
        ]);
    }
}
