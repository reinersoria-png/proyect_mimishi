<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoEnvio extends Model
{
    protected $table = 'seguimiento_envios';

    protected $fillable = [
        'envio_id',
        'registrado_por',
        'estado',
        'ubicacion',
        'descripcion',
        'fecha_evento',
        'visible_cliente',
    ];

    protected $casts = [
        'fecha_evento' => 'datetime',
        'visible_cliente' => 'boolean',
    ];

    public function envio()
    {
        return $this->belongsTo(Envio::class, 'envio_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
