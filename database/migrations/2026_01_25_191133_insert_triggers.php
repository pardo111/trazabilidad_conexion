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


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        DB::unprepared("DROP TRIGGER IF EXISTS bi_establecimientos");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_personas");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_tratamientos_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_users");
        DB::unprepared("DROP TRIGGER IF EXISTS bi_registro_inventarios");
     
    }
};
