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
        Schema::create('bitacora_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_user');
            $table->enum('method_http',['PUT','DELETE','POST','UPDATE','GET']);
            $table->string('ip',15);
            $table->string('dispositivo');
            $table->text('token');
            $table->string('endpoint_consumido');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitacora_usuarios');
    }
};
