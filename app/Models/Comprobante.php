<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comprobante extends Model
{
    protected $table = 'comprobantes';

    protected $fillable = [
        'pedido_id',
        'tipo_comprobante',
        'serie',
        'correlativo',
        'tipo_documento',
        'numero_documento',
        'nombre_razon_social',
        'direccion_fiscal',
        'subtotal',
        'igv',
        'total',
        'moneda',
        'estado',
        'fecha_emision',
        'codigo_sunat',
        'respuesta_sunat',
        'ruta_xml',
        'ruta_pdf',
        'ruta_cdr',
    ];

    protected $casts = [
        'correlativo' => 'integer',
        'subtotal' => 'decimal:2',
        'igv' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_emision' => 'datetime',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
