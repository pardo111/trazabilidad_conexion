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
        Schema::create('establecimientos', function (Blueprint $table) {
            $table->increments("id");
            $table->timestamps();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->string('establecimiento');
            $table->string('direccion');
            $table->enum("estado", allowed: ["ACTIVO", "INACTIVO"])->default("ACTIVO");
            $table->enum("tipo", [
                "bodega", 
                "punto de venta", 
                "almacen",
                "proveedor",
                'Punto de Origen de Lotes']
                )->default("punto de venta");
            $table->string("pais", 12);
            $table->unsignedBigInteger('municipio_id')
                ->references('id')
                ->on('municipios')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('establecimientos');
    }
};
