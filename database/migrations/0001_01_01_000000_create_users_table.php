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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_first_login')->default(true);
            $table->string('password');
            $table->timestamps();
            $table->unsignedInteger('id_persona');
            $table->foreign('id_persona')
                ->references('id')
                ->on('personas')
                ->onDelete('cascade');
            $table->enum("estado", allowed: ["ACTIVO", "INACTIVO"])->default("ACTIVO");
            $table->text('foto_perfil')->nullable(true);
            $table->timestamp('fecha_primer_acceso')->nullable(true);
            $table->string('google_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
