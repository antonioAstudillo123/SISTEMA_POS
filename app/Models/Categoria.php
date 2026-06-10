<?php

namespace App\Models;

use Database\Factories\CategoriaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = "categorias";

    protected $fillable = ['categoria', 'activo'];


    protected static function newFactory()
    {
        return CategoriaFactory::new();
    }

    public function scopeActivos(Builder $query)
    {
        return $query->where('activo', true);
    }


    /**Una categoria puede tener muchos productos */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id', 'id');
    }
}
