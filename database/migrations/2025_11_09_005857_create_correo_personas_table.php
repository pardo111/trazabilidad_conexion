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
        Schema::create('correo_personas', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->string('email', 40)
                ->nullable(false)
                ->unique();
            $table->enum(
                'estado',
                ['activo', 'inactivo']
            )
                ->nullable(false)
                ->default('activo')
                ->index();
            $table->unsignedInteger('id_persona')
                ->index();


            //LLAVES FORANEAS
            $table->foreign('id_persona')
                ->references('id')
                ->on('personas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correo_personas');
    }
};
