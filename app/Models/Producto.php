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
        'presentacion',
        'stock',
        'activo'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];


    /**
     * FACTORYS
     */


    protected static function newFactory()
    {
        return ProductoFactory::new();
    }


    /**
     * BLOQUE DE RELACIONES
     */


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


    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'producto_id', 'id');
    }


    public function productoEventos()
    {
        return $this->hasMany(ProductoEvento::class, 'producto_id', 'id');
    }



    /**
     * BLOQUE DE REGLAS DE NEGOCIO
     */


    //Regla de negocio la cual valida que el producto actual, tenga stock suficiente 
    public function tieneStockSuficiente(int $cantidad): bool
    {
        return $this->stock >= $cantidad;
    }

    /**
     * BLOQUE DE SCOPES
     */


    //Scope para filtrar solo aquellos productos que tengan un stock mayor a la cantidad que manden 
    public function scopeConStock(Builder $query, int $cantidad): Builder
    {

        return $query->where('stock', '>=', $cantidad);
    }


    /**Obtenemos la categoria de un producto especifico */
    public function scopeConCategoria(Builder $query): Builder
    {
        return $query->with(['categoria' => function ($query) {
            $query->select('id', 'categoria');
        }]);
    }

    public function scopeSeleccionarCampos(Builder $query, array $campos): Builder
    {
        return $query->select($campos);
    }


    //Scope para filtrar solo productos activos
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}
