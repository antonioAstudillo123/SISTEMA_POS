<?php

namespace App\Models;

use Database\Factories\CategoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = "categorias";

    protected $fillable = ['nombre'];


    protected static function newFactory()
    {
        return CategoriaFactory::new();
    }



    /**Una categoria puede tener muchos productos */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id', 'id');
    }
}
