<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $table = 'facturas';

    protected $fillable = [
        'salida_id',
        'numero_factura',
        'subtotal',
        'iva',
        'total',
        'estado',
    ];

    public function salida()
    {
        return $this->belongsTo(Salida::class);
    }
}