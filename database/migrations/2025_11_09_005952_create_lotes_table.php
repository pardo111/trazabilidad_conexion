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
        Schema::create('lotes', function (Blueprint $table) {
            $table->increments("id");
            $table->timestamps();
            $table->enum(
                "estado",
                ["activo", "inactivo"]
            )
                ->default("activo")->index();
            $table->enum(
                "unidad_medida",
                ["kilogramos", "litros", "libras"]
            )
                ->default("kilogramos")->index()    ;
            $table->string('codigo_consulta_datos',20)->index()->unique();
            $table->decimal("cantidad", 8, 2);
            $table->date("fecha_siembra");
            $table->date("fecha_cosecha")->nullable();
            $table->unsignedInteger("producto_id");
            $table->string('path_foto')->nullable(true);
            $table->foreign("producto_id")
                ->references("id")
                ->on("productos")
                ->onDelete("cascade");
            $table->unsignedInteger("persona_id");
            $table->foreign("persona_id")
                ->references("id")
                ->on("personas")
                ->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
