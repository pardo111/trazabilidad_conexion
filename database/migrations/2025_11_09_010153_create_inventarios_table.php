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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->increments("id");
            $table->timestamps();
            $table->unsignedInteger("lote_id");
            $table->foreign("lote_id")
                ->references("id")
                ->on("lotes")
                ->onDelete("cascade");
            $table->enum(
                "unidad_medida",
                ["kilogramos", "litros", "libras"]
            );   
                     $table->string('codigo_rastreo', 50)->index()->unique();

            $table->unsignedInteger("establecimiento_id");

            $table->foreign("establecimiento_id")
                ->references("id")
                ->on("establecimientos")
                ->onDelete("cascade");
            $table->decimal('cantidad_actual', 8, 2);
            $table->decimal('cantidad_minima', 8, 2);
            $table->decimal('cantidad_maxima', 8, 2);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->unique(['establecimiento_id', 'lote_id'], 'establecimiento_id_lote_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
