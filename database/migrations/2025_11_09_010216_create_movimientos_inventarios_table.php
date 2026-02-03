<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * tabla que revisa los envios
     * 
     */
    public function up(): void
    {
        Schema::create('movimientos_inventarios', function (Blueprint $table) {
            $table->increments("id");
            $table->string('codigo_rastreo', 50)->index();
            $table->unsignedInteger("lote_id");
             $table->enum(
                "unidad_medida",
                ["kilogramos", "litros", "libras"]
            );  
            $table->foreign("lote_id")
                ->references("id")
                ->on("lotes")
                ->onDelete("cascade");
            $table->unsignedInteger("establecimiento_origen_id");
            $table->foreign("establecimiento_origen_id")
                ->references("id")
                ->on("establecimientos")
                ->onDelete("cascade");
            $table->unsignedInteger("establecimiento_destino_id");
            $table->foreign("establecimiento_destino_id")
                ->references("id")
                ->on("establecimientos")
                ->onDelete("cascade");
            $table->decimal('cantidad_movida', 8, 2);
            $table->enum('tipo_movimiento', ['ENTRADA', 'SALIDA', 'TRASLADO'])->default('entrada');
            $table->date('fecha_movimiento');
            $table->text("observaciones")->nullable();
            $table->enum('estado', ['pendiente', 'completado', 'cancelado'])->default('pendiente');
            $table->unsignedInteger("usuario_id");
            $table->foreign("usuario_id")
                ->references("id")
                ->on("users")
                ->onDelete("cascade");
            $table->dateTime('fecha_llego');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventarios');
    }
};
