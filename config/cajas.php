<?php



return [

    /*
    |--------------------------------------------------------------------------
    | Apertura de caja
    |--------------------------------------------------------------------------
    */

    'caja_aperturada_correctamente' => 'La caja se aperturó correctamente.',

    'ya_existe_caja_abierta' => 'No se puede aperturar una nueva caja porque ya existe una caja abierta.',

    'monto_inicial_invalido' => 'El monto inicial no puede ser negativo.',

    'error_aperturando_caja' => 'Ocurrió un error al aperturar la caja.',


    /*
    |--------------------------------------------------------------------------
    | Cierre de caja
    |--------------------------------------------------------------------------
    */

    'caja_cerrada_correctamente' => 'La caja se cerró correctamente.',

    'no_hay_caja_abierta' => 'No existe una caja abierta para realizar el cierre.',

    'conteo_fisico_invalido' => 'El conteo físico debe ser mayor o igual a cero.',

    'error_cerrando_caja' => 'Ocurrió un error al cerrar la caja.',

    'monto_fisico_en_cero_pero_habia_ventas' => 'El conteo físico es cero, pero existe un monto esperado en caja. Agregue una observación para continuar.'

];
