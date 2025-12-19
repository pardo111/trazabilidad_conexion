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
        Schema::create('tratamientos_lotes', function (Blueprint $table) {
            $table->increments("id");
            $table->unsignedInteger("tratamiento_id");
            $table->foreign("tratamiento_id")
                ->references("id")
                ->on("tratamientos")
                ->onDelete("cascade");
            $table->unsignedInteger("lote_id");
            $table->foreign("lote_id")
                ->references("id")
                ->on("lotes")
                ->onDelete("cascade");
            $table->enum("estado", ["activo", "inactivo"])->default("activo");
            $table->date("fecha_aplicacion");
            $table->decimal("cantidad_aplicada", 8, 2);
            $table->enum("unidad_medida", ["kilogramos", "litros", "libras"])->default("kilogramos");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tratamientos_lotes');
    }
};
