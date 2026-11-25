<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZonaEntrega extends Model
{
    protected $table = 'zonas_entrega';

    protected $fillable = [
        'nombre',
        'departamento',
        'provincia',
        'distrito',
        'tipo_entrega',
        'costo_envio',
        'tiempo_estimado_dias',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'costo_envio' => 'decimal:2',
        'tiempo_estimado_dias' => 'integer',
        'activo' => 'boolean',
    ];

    public function horarios()
    {
        return $this->hasMany(HorarioEntrega::class, 'zona_entrega_id');
    }

    public function envios()
    {
        return $this->hasMany(Envio::class, 'zona_entrega_id');
    }
}
