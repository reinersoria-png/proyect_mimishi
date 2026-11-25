<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transportista extends Model
{
    protected $table = 'transportistas';

    protected $fillable = [
        'tipo',
        'user_id',
        'nombre',
        'documento_identidad',
        'telefono',
        'email',
        'empresa',
        'placa_vehiculo',
        'tipo_vehiculo',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function envios()
    {
        return $this->hasMany(Envio::class, 'transportista_id');
    }
}
