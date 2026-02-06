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
        Schema::create('personas', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->string('nombres', 30)
                ->nullable(false);
            $table->string('apellidos', 30)
                ->nullable(false);
            $table->string('DUI', 10)
                ->nullable(false)
                ->unique()
                ->index();
            $table->string('direccion', 300)
                ->nullable(false);
            $table->enum(
                'estado',
                ['activo', 'inactivo']
            )
                ->nullable(false)
                ->default('activo')
                ->index();
            $table->unsignedBigInteger('id_municipio')
                ->references('id')
                ->on('municipios')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
