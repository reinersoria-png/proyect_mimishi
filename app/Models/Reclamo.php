<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamo extends Model
{
    protected $table = 'reclamos';

    protected $fillable = [
        'numero_reclamo',
        'user_id',
        'pedido_id',
        'tipo',
        'nombre_cliente',
        'tipo_documento',
        'numero_documento',
        'email',
        'telefono',
        'direccion_cliente',
        'bien_contratado',
        'monto_reclamado',
        'descripcion',
        'pedido_cliente',
        'estado',
        'atendido_por',
        'respuesta',
        'fecha_presentacion',
        'fecha_respuesta',
    ];

    protected $casts = [
        'monto_reclamado' => 'decimal:2',
        'fecha_presentacion' => 'datetime',
        'fecha_respuesta' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function atendidoPor()
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }
}
