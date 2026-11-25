<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'numero_pedido',
        'user_id',
        'subtotal',
        'descuento',
        'costo_envio',
        'total',
        'estado',
        'destinatario',
        'telefono_entrega',
        'departamento_entrega',
        'provincia_entrega',
        'distrito_entrega',
        'direccion_entrega',
        'referencia_entrega',
        'observaciones',
        'fecha_pago',
        'fecha_cancelacion',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'costo_envio' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_pago' => 'datetime',
        'fecha_cancelacion' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles()
    {
        return $this->hasMany(PedidoDetalle::class, 'pedido_id');
    }

    public function estados()
    {
        return $this->hasMany(PedidoEstado::class, 'pedido_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'pedido_id');
    }

    public function envios()
    {
        return $this->hasMany(Envio::class, 'pedido_id');
    }

    public function comprobantes()
    {
        return $this->hasMany(Comprobante::class, 'pedido_id');
    }

    public function reclamos()
    {
        return $this->hasMany(Reclamo::class, 'pedido_id');
    }
}
