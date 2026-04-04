<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{

    protected $table = 'productos';


    protected $fillable = [
        'marca_id',
        'categoria_id',
        'nombre',
        'descripcion',
        'sku',
        'precio',
        'presentacion'
    ];


    /** Un producto pertenece a una categoria  */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id', 'id');
    }


    /**Un producto pertenece a una marca */
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id', 'id');
    }


    /**Un producto puede tener muchas coincidencias con detalle ventas */
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id', 'id');
    }
}
