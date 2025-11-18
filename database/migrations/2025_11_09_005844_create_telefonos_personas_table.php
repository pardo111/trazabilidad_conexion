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
        Schema::create('telefonos_personas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('telefono', 10)
                ->nullable(false)
                ->index()
                ->unique();
            $table->string('pais',5)
                ->nullable(false);
            $table->enum(
                'estado',
                ['activo', 'inactivo']
            )->nullable(false)->default('activo')->index();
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
        Schema::dropIfExists('telefonos_personas');
    }
};
