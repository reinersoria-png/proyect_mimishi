<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioEntrega extends Model
{
    protected $table = 'horarios_entrega';

    protected $fillable = [
        'zona_entrega_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'capacidad_maxima',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
        'capacidad_maxima' => 'integer',
        'activo' => 'boolean',
    ];

    public function zona()
    {
        return $this->belongsTo(ZonaEntrega::class, 'zona_entrega_id');
    }
}
