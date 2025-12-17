<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class crt_instrumentacion_didactica extends Model
{
    use HasFactory;

    protected $table = 'crt_instrumentacion_didacticas';

    protected $fillable = [
        'periodo',
        'materia',
        'grupo',
        'actividades_aprendizaje',
        'actividades_ensenanza',
        'desarrollo_competencias',
        'horas',
        'no_de_unidad',
        'rfc',
        'actividades_aprendizaje1',
        'actividades_ensenanza1',
        'desarrollo_competencias1',
    ];

    protected $casts = [
        'horas' => 'integer',
        'no_de_unidad' => 'integer',
    ];
}
