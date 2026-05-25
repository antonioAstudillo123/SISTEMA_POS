<?php

return [
    'venta_en_curso' => [
        // Errores o Advertencias
        'producto_no_encontrado' => 'No se encontraron coincidencias para la búsqueda realizada.',
        'producto_sin_stock'     => 'No hay existencias disponibles para cubrir la cantidad solicitada.',
        'cantidad_minima'        => 'Has alcanzado el límite mínimo (1). Si no lo necesitas, elimina el artículo del carrito.',
        'stock_insuficiente'     => 'Solo quedan :cantidad unidades disponibles en inventario.',
        'productos_faltantes' => 'No se puede procesar la venta. Algunos productos ya no están disponibles o no existen.',
        'no_hay_productos_agregados' => 'No se puede registrar la venta porque aún no has agregado ningún producto al carrito. Por favor, selecciona al menos un artículo para continuar.',
        'productos_carrito_invalidos' => 'Datos de productos incompletos o con formato incorrecto. Por favor, verifica las cantidades e identificadores.',
        'productos_sin_stock_suficiente' => 'Stock insuficiente. Algunos de los productos seleccionados ya no cuentan con existencias disponibles para la cantidad solicitada.',
        'pago_insuficiente' => 'El monto recibido no es suficiente para cubrir el total de la venta. Por favor, verifica el importe e inténtalo nuevamente.',
        'venta_no_persistida' => 'No se pudo registrar la venta en este momento. Por favor, inténtalo nuevamente.',
        'no_hay_cajas_abiertas' => 'No se puede registrar una venta, porque no hay cajas abiertas.',

        // Acciones de Éxito
        'producto_agregado'      => 'Producto añadido correctamente al carrito.',
        'producto_incrementado'  => 'Se ha actualizado la cantidad del producto.',
        'producto_eliminado'     => 'El artículo ha sido removido de la venta actual.',
        'carrito_vaciado'        => 'Se han quitado todos los productos del carrito.',
        'venta_registrada_con_exito' => 'Venta registrada con éxito.',
    ],
];
