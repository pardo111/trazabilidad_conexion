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
        DB::unprepared("
    CREATE TRIGGER bd_establecimientos
    BEFORE DELETE ON establecimientos
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar establecimientos';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_lotes
    BEFORE DELETE ON lotes
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar lotes';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_personas
    BEFORE DELETE ON personas
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar personas';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_tratamientos_lotes
    BEFORE DELETE ON tratamientos_lotes
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar tratamientos de lotes';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_users
    BEFORE DELETE ON users
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar usuarios';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_usuarios_permisos
    BEFORE DELETE ON usuarios_permisos
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar permisos de usuario';
    END
");


        DB::unprepared("
    CREATE TRIGGER bd_registro_inventarios
    BEFORE DELETE ON registro_inventarios
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar registros de inventario';
    END
");



        DB::unprepared("
    CREATE TRIGGER bd_movimientos_inventarios
    BEFORE DELETE ON movimientos_inventarios
    FOR EACH ROW
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No está permitido eliminar movimientos de inventario';
    END
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS bd_establecimientos");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_personas");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_tratamientos_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_users");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_usuarios_permisos");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_registro_inventarios");
        DB::unprepared("DROP TRIGGER IF EXISTS bd_movimientos_inventarios");
    }
};
