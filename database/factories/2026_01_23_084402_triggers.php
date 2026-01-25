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
DB::unprepared("
CREATE TRIGGER ai_lotes
AFTER INSERT ON lotes
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, valores_despues
    ) VALUES (
        'lotes',
        'INSERT',
        NEW.id,
        JSON_OBJECT(
            'estado', NEW.estado,
            'unidad_medida', NEW.unidad_medida,
            'cantidad', NEW.cantidad,
            'fecha_siembra', NEW.fecha_siembra,
            'fecha_cosecha', NEW.fecha_cosecha,
            'producto_id', NEW.producto_id,
            'persona_id', NEW.persona_id
        )
    );
END;
");
DB::unprepared("
CREATE TRIGGER bu_lotes
BEFORE UPDATE ON lotes
FOR EACH ROW
BEGIN
    DECLARE antes JSON DEFAULT JSON_OBJECT();
    DECLARE despues JSON DEFAULT JSON_OBJECT();

    IF OLD.estado <> NEW.estado THEN
        SET antes = JSON_SET(antes,'$.estado',OLD.estado);
        SET despues = JSON_SET(despues,'$.estado',NEW.estado);
    END IF;

    IF OLD.cantidad <> NEW.cantidad THEN
        SET antes = JSON_SET(antes,'$.cantidad',OLD.cantidad);
        SET despues = JSON_SET(despues,'$.cantidad',NEW.cantidad);
    END IF;

    IF OLD.fecha_cosecha <> NEW.fecha_cosecha THEN
        SET antes = JSON_SET(antes,'$.fecha_cosecha',OLD.fecha_cosecha);
        SET despues = JSON_SET(despues,'$.fecha_cosecha',NEW.fecha_cosecha);
    END IF;

    IF JSON_LENGTH(despues) > 0 THEN
        INSERT INTO bitacora_db (
            tabla, accion, registro_id, valores_antes, valores_despues
        ) VALUES (
            'lotes',
            'UPDATE',
            OLD.id,
            antes,
            despues
        );
    END IF;
END;
");
DB::unprepared("
CREATE TRIGGER ai_establecimientos
AFTER INSERT ON establecimientos
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, valores_despues
    ) VALUES (
        'establecimientos',
        'INSERT',
        NEW.id,
        JSON_OBJECT(
            'establecimiento', NEW.establecimiento,
            'direccion', NEW.direccion,
            'latitud', NEW.latitud,
            'longitud', NEW.longitud,
            'estado', NEW.estado,
            'tipo', NEW.tipo
        )
    );
END;
");

DB::unprepared("
CREATE TRIGGER bu_establecimientos
BEFORE UPDATE ON establecimientos
FOR EACH ROW
BEGIN
    DECLARE a JSON DEFAULT JSON_OBJECT();
    DECLARE d JSON DEFAULT JSON_OBJECT();

    IF OLD.estado <> NEW.estado THEN
        SET a = JSON_SET(a,'$.estado',OLD.estado);
        SET d = JSON_SET(d,'$.estado',NEW.estado);
    END IF;

    IF OLD.direccion <> NEW.direccion THEN
        SET a = JSON_SET(a,'$.direccion',OLD.direccion);
        SET d = JSON_SET(d,'$.direccion',NEW.direccion);
    END IF;

    IF JSON_LENGTH(d) > 0 THEN
        INSERT INTO bitacora_db(tabla,accion,registro_id,valores_antes,valores_despues)
        VALUES ('establecimientos','UPDATE',OLD.id,a,d);
    END IF;
END;
");
 DB::unprepared("
CREATE TRIGGER ai_movimientos_inventarios
AFTER INSERT ON movimientos_inventarios
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, valores_despues
    ) VALUES (
        'movimientos_inventarios',
        'INSERT',
        NEW.id,
        JSON_OBJECT(
            'lote_id', NEW.lote_id,
            'cantidad_movida', NEW.cantidad_movida,
            'tipo_movimiento', NEW.tipo_movimiento,
            'estado', NEW.estado
        )
    );
END;
");
DB::unprepared("
CREATE TRIGGER bu_movimientos_inventarios
BEFORE UPDATE ON movimientos_inventarios
FOR EACH ROW
BEGIN
    DECLARE a JSON DEFAULT JSON_OBJECT();
    DECLARE d JSON DEFAULT JSON_OBJECT();

    IF OLD.estado <> NEW.estado THEN
        SET a = JSON_SET(a,'$.estado',OLD.estado);
        SET d = JSON_SET(d,'$.estado',NEW.estado);
    END IF;

    IF OLD.fecha_llego <> NEW.fecha_llego THEN
        SET a = JSON_SET(a,'$.fecha_llego',OLD.fecha_llego);
        SET d = JSON_SET(d,'$.fecha_llego',NEW.fecha_llego);
    END IF;

    IF JSON_LENGTH(d) > 0 THEN
        INSERT INTO bitacora_db(tabla,accion,registro_id,valores_antes,valores_despues)
        VALUES ('movimientos_inventarios','UPDATE',OLD.id,a,d);
    END IF;
END;
");
DB::unprepared("
CREATE TRIGGER ai_personas
AFTER INSERT ON personas
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, valores_despues
    ) VALUES (
        'personas',
        'INSERT',
        NEW.id,
        JSON_OBJECT(
            'nombres', NEW.nombres,
            'apellidos', NEW.apellidos,
            'DUI', NEW.DUI,
            'estado', NEW.estado
        )
    );
END;
");
DB::unprepared("
CREATE TRIGGER bu_personas
BEFORE UPDATE ON personas
FOR EACH ROW
BEGIN
    DECLARE a JSON DEFAULT JSON_OBJECT();
    DECLARE d JSON DEFAULT JSON_OBJECT();

    IF OLD.estado <> NEW.estado THEN
        SET a = JSON_SET(a,'$.estado',OLD.estado);
        SET d = JSON_SET(d,'$.estado',NEW.estado);
    END IF;

    IF JSON_LENGTH(d) > 0 THEN
        INSERT INTO bitacora_db(tabla,accion,registro_id,valores_antes,valores_despues)
        VALUES ('personas','UPDATE',OLD.id,a,d);
    END IF;
END;
");
DB::unprepared("
CREATE TRIGGER ai_users
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, valores_despues
    ) VALUES (
        'users',
        'INSERT',
        NEW.id,
        JSON_OBJECT(
            'email', NEW.email,
            'estado', NEW.estado
        )
    );
END;
");
DB::unprepared("
CREATE TRIGGER bu_users
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    DECLARE a JSON DEFAULT JSON_OBJECT();
    DECLARE d JSON DEFAULT JSON_OBJECT();

    IF OLD.estado <> NEW.estado THEN
        SET a = JSON_SET(a,'$.estado',OLD.estado);
        SET d = JSON_SET(d,'$.estado',NEW.estado);
    END IF;

    IF OLD.email <> NEW.email THEN
        SET a = JSON_SET(a,'$.email',OLD.email);
        SET d = JSON_SET(d,'$.email',NEW.email);
    END IF;

    IF JSON_LENGTH(d) > 0 THEN
        INSERT INTO bitacora_db(tabla,accion,registro_id,valores_antes,valores_despues)
        VALUES ('users','UPDATE',OLD.id,a,d);
    END IF;
END;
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
