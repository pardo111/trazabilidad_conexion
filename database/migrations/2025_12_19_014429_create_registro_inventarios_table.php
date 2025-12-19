<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * lleva el control de los cambios en el inventario
     * 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registro_inventarios', function (Blueprint $table) {
            $table->increments("id");
            $table->unsignedInteger("inventario_id");
            $table->foreign("inventario_id")
                ->references("id")
                ->on("inventarios")
                ->onDelete("cascade");
            $table->decimal('cantidad_anterior', 8, 2);
            $table->decimal('cantidad_nueva', 8, 2);
            $table->enum('tipo_cambio', ['entrada', 'salida', 'ajuste'])->default('ajuste');
            $table->unsignedInteger("usuario_id");
            $table->foreign("usuario_id")
                ->references("id")
                ->on("usuarios")
                ->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro_inventarios');
    }
};
