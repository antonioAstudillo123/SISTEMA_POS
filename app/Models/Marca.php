<?php

namespace App\Models;

use Database\Factories\MarcaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{

    use HasFactory;

    protected $table = 'marcas';

    protected $fillable = ['marca', 'activo'];



    protected static function newFactory()
    {
        return MarcaFactory::new();
    }



    /** Una marca puede tener muchos productos asociados */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'marca_id', 'id');
    }


    public function scopeActivos(Builder $query)
    {
        return $query->where('activo', true);
    }
}
