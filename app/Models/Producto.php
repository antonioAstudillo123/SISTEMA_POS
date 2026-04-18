<?php

namespace App\Models;

use Database\Factories\ProductoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Producto extends Model
{
    use HasFactory;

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


    protected static function newFactory()
    {
        return ProductoFactory::new();
    }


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


    //Scope para filtrar solo productos activos
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }


    public function scopeConStock(Builder $query, int $cantidad): Builder
    {

        return $query->where('stock', '>=', $cantidad);
    }


    public function tieneStockSuficiente(int $cantidad): bool
    {
        return $this->stock >= $cantidad;
    }
}
