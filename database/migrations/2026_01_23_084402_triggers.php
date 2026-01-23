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



        // ================= ESTABLECIMIENTOS =================

        DB::unprepared("
        CREATE TRIGGER bi_establecimientos
        BEFORE INSERT ON establecimientos
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (tabla, accion, registro_id, fecha_evento)
            VALUES ('establecimientos', 'INSERT', NULL, NOW());
        END
    ");

        DB::unprepared("
        CREATE TRIGGER bu_establecimientos
        BEFORE UPDATE ON establecimientos
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (
                tabla, accion, registro_id,
                valores_antes, valores_despues, fecha_evento
            ) VALUES (
                'establecimientos',
                'UPDATE',
                OLD.id,
                JSON_OBJECT('estado', OLD.estado, 'direccion', OLD.direccion),
                JSON_OBJECT('estado', NEW.estado, 'direccion', NEW.direccion),
                NOW()
            );
        END
    ");

        // ================= LOTES =================

        DB::unprepared("
        CREATE TRIGGER bi_lotes
        BEFORE INSERT ON lotes
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (tabla, accion, fecha_evento)
            VALUES ('lotes','INSERT',NOW());
        END
    ");

        DB::unprepared("
        CREATE TRIGGER bu_lotes
        BEFORE UPDATE ON lotes
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (
                tabla, accion, registro_id,
                valores_antes, valores_despues, fecha_evento
            ) VALUES (
                'lotes',
                'UPDATE',
                OLD.id,
                JSON_OBJECT('estado', OLD.estado, 'cantidad', OLD.cantidad),
                JSON_OBJECT('estado', NEW.estado, 'cantidad', NEW.cantidad),
                NOW()
            );
        END
    ");

        // ================= PERSONAS =================

        DB::unprepared("
        CREATE TRIGGER bi_personas
        BEFORE INSERT ON personas
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (tabla, accion, fecha_evento)
            VALUES ('personas','INSERT',NOW());
        END
    ");

        DB::unprepared("
        CREATE TRIGGER bu_personas
        BEFORE UPDATE ON personas
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (
                tabla, accion, registro_id,
                valores_antes, valores_despues, fecha_evento
            ) VALUES (
                'personas',
                'UPDATE',
                OLD.id,
                JSON_OBJECT('estado', OLD.estado),
                JSON_OBJECT('estado', NEW.estado),
                NOW()
            );
        END
    ");

        // ================= TRATAMIENTOS LOTES =================

        DB::unprepared("
        CREATE TRIGGER bi_tratamientos_lotes
        BEFORE INSERT ON tratamientos_lotes
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (tabla, accion, fecha_evento)
            VALUES ('tratamientos_lotes','INSERT',NOW());
        END
    ");

        DB::unprepared("
        CREATE TRIGGER bu_tratamientos_lotes
        BEFORE UPDATE ON tratamientos_lotes
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (
                tabla, accion, registro_id,
                valores_antes, valores_despues, fecha_evento
            ) VALUES (
                'tratamientos_lotes',
                'UPDATE',
                OLD.id,
                JSON_OBJECT('estado', OLD.estado, 'cantidad_aplicada', OLD.cantidad_aplicada),
                JSON_OBJECT('estado', NEW.estado, 'cantidad_aplicada', NEW.cantidad_aplicada),
                NOW()
            );
        END
    ");

        // ================= USERS =================

        DB::unprepared("
        CREATE TRIGGER bi_users
        BEFORE INSERT ON users
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (tabla, accion, fecha_evento)
            VALUES ('users','INSERT',NOW());
        END
    ");

        DB::unprepared("
        CREATE TRIGGER bu_users
        BEFORE UPDATE ON users
        FOR EACH ROW
        BEGIN
            INSERT INTO bitacora_db (
                tabla, accion, registro_id,
                valores_antes, valores_despues, fecha_evento
            ) VALUES (
                'users',
                'UPDATE',
                OLD.id,
                JSON_OBJECT('estado', OLD.estado, 'email', OLD.email),
                JSON_OBJECT('estado', NEW.estado, 'email', NEW.email),
                NOW()
            );
        END
    ");

        // ================= INVENTARIOS =================

        DB::unprepared("
    CREATE TRIGGER bi_registro_inventarios
    BEFORE INSERT ON registro_inventarios
    FOR EACH ROW
    BEGIN
        DECLARE stock_actual DECIMAL(10,2);

        SELECT cantidad_actual
        INTO stock_actual
        FROM inventarios
        WHERE id = NEW.inventario_id
        FOR UPDATE;

        IF stock_actual IS NULL THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Inventario no existe';
        END IF;

        -- Validar solo cuando sea salida
        IF NEW.tipo_cambio = 'salida' AND stock_actual < NEW.cantidad_nueva THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Stock insuficiente';
        END IF;
    END
");

        DB::unprepared("
    CREATE TRIGGER ai_registro_inventarios
    AFTER INSERT ON registro_inventarios
    FOR EACH ROW
    BEGIN
        UPDATE inventarios
        SET cantidad_actual = NEW.cantidad_nueva
        WHERE id = NEW.inventario_id;
    END
");
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS bi_establecimientos");
        DB::unprepared("DROP TRIGGER IF EXISTS bu_establecimientos");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bu_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_personas");
        DB::unprepared("DROP TRIGGER IF EXISTS bu_personas");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_tratamientos_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bu_tratamientos_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_users");
        DB::unprepared("DROP TRIGGER IF EXISTS bu_users");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_registro_inventarios");
        DB::unprepared("DROP TRIGGER IF EXISTS ai_registro_inventarios");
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
