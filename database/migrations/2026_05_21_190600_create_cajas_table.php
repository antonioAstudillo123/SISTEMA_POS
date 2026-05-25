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
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->decimal('monto_inicial', 10, 2);
            $table->decimal('monto_final_esperado', 10, 2)->nullable();
            $table->decimal('conteo_fisico', 10, 2)->nullable();
            $table->decimal('diferencia', 10, 2)->nullable();

            $table->dateTime('fecha_apertura');
            $table->dateTime('fecha_cierre')->nullable();
            $table->enum('estatus', ['ABIERTA', 'CERRADA'])->default('ABIERTA');
            $table->text('observaciones_apertura')->nullable();
            $table->text('observaciones_cierre')->nullable();

            $table->foreignId('usuario_apertura_id')
                ->nullable()
                ->constrained('users');

            $table->foreignId('usuario_cierre_id')
                ->nullable()
                ->constrained('users');


            $table->timestamps();

            $table->index('estatus');
            $table->index('fecha_apertura');
            $table->index('fecha_cierre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};
