<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("CREATE TABLE bitacora_db (
    id_bitacora        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    tabla              VARCHAR(64) NOT NULL,
    accion             ENUM('INSERT','UPDATE','DELETE','DELETE_INTENTO') NOT NULL,
    registro_id        BIGINT UNSIGNED NULL,
    usuario_app_id     BIGINT UNSIGNED NULL,
    valores_antes      JSON NULL,
    valores_despues    JSON NULL,
    fecha_evento       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_tabla (tabla),
    INDEX idx_accion (accion),
    INDEX idx_registro (registro_id),
    INDEX idx_usuario_app (usuario_app_id),
    INDEX idx_fecha (fecha_evento)
) ENGINE=InnoDB;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP TABLE IF EXISTS bitacora_db");
    }
};
