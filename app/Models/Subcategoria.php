<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // ← IMPORTANTE
use App\Models\Categoria;   // ← IMPORTANTE
use App\Models\Producto;    // ← IMPORTANTE

class Subcategoria extends Model
{
    use HasFactory;

    protected $table = 'subcategorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria_id'
    ];

    // Una subcategoría pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Una subcategoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}