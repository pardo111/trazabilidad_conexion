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
        Schema::create('usuarios_permisos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedInteger('id_permisos');
            $table->unsignedInteger('id_user');
            $table->enum('estado', ['activo', 'inactivo'])
                ->default('activo')
                ->nullable(false)
                ->index();

            //LLAVES FORANEAS
            $table->foreign('id_permisos')
                ->references('id')
                ->on('permisos')
                ->cascadeOnDelete();
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios_permisos');
    }
};
