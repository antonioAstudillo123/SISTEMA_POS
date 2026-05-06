<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movimientos_inventarios', function (Blueprint $table) {
            $table->enum('tipo', ['ENTRADA', 'SALIDA', 'AJUSTE']);
            $table->string('motivo');
            $table->unsignedInteger('cantidad');
            $table->unsignedBigInteger('stock_anterior');
            $table->unsignedBigInteger('stock_nuevo');
            $table->text('observacion')->nullable();
            $table->unsignedBigInteger('producto_id');
            $table->unsignedBigInteger('venta_id')->nullable();
            $table->unsignedBigInteger('usuario_id');


            $table->foreign('venta_id')->references('id')->on('ventas');
            $table->foreign('usuario_id')->references('id')->on('users');
            $table->foreign('producto_id')->references('id')->on('productos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos_inventarios', function (Blueprint $table) {
            $table->dropForeign(['venta_id']);
            $table->dropForeign(['usuario_id']);
            $table->dropForeign(['producto_id']);

            $table->dropColumn([
                'tipo',
                'motivo',
                'cantidad',
                'stock_anterior',
                'stock_nuevo',
                'venta_id',
                'usuario_id',
                'observacion',
                'producto_id'
            ]);
        });
    }
};
