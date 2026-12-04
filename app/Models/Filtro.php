<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filtro extends Model
{
    protected $table = 'filtros';
    protected $fillable = ['subcategoria', 'grupo', 'valor', 'activo'];
    protected $casts = ['activo' => 'boolean'];
}
