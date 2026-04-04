<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $table = 'marcas';

    protected $fillable = ['marca'];


    /** Una marca puede tener muchos productos asociados */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'marca_id', 'id');
    }
}
