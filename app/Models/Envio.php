<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    protected $table = 'envios';

    protected $fillable = [
        'numero_envio',
        'pedido_id',
        'zona_entrega_id',
        'transportista_id',
        'tipo_envio',
        'estado',
        'codigo_seguimiento',
        'costo_envio',
        'fecha_programada',
        'fecha_despacho',
        'fecha_entrega',
        'observaciones',
    ];

    protected $casts = [
        'costo_envio' => 'decimal:2',
        'fecha_programada' => 'datetime',
        'fecha_despacho' => 'datetime',
        'fecha_entrega' => 'datetime',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function zona()
    {
        return $this->belongsTo(ZonaEntrega::class, 'zona_entrega_id');
    }

    public function transportista()
    {
        return $this->belongsTo(Transportista::class, 'transportista_id');
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoEnvio::class, 'envio_id');
    }

    public function seguimientoCliente()
    {
        return $this->hasMany(SeguimientoEnvio::class, 'envio_id')
            ->where('visible_cliente', true)
            ->orderBy('fecha_evento')
            ->orderBy('id');
    }
}
