<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CrtInstrumentacionDidacticaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'periodo' => $this->periodo,
            'materia' => $this->materia,
            'grupo' => $this->grupo,
            'actividades_aprendizaje' => $this->actividades_aprendizaje,
            'actividades_ensenanza' => $this->actividades_ensenanza,
            'desarrollo_competencias' => $this->desarrollo_competencias,
            'horas' => $this->horas,
            'no_de_unidad' => $this->no_de_unidad,
            'rfc' => $this->rfc,
            'actividades_aprendizaje1' => $this->actividades_aprendizaje1,
            'actividades_ensenanza1' => $this->actividades_ensenanza1,
            'desarrollo_competencias1' => $this->desarrollo_competencias1,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
