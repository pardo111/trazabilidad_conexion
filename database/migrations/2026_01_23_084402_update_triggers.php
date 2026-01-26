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
CREATE TRIGGER au_establecimientos
AFTER UPDATE ON establecimientos
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- latitud
    IF NOT (OLD.latitud <=> NEW.latitud) THEN
        SET json_before = JSON_SET(json_before, '$.latitud', OLD.latitud);
        SET json_after  = JSON_SET(json_after,  '$.latitud', NEW.latitud);
        SET hubo_cambio = TRUE;
    END IF;

    -- longitud
    IF NOT (OLD.longitud <=> NEW.longitud) THEN
        SET json_before = JSON_SET(json_before, '$.longitud', OLD.longitud);
        SET json_after  = JSON_SET(json_after,  '$.longitud', NEW.longitud);
        SET hubo_cambio = TRUE;
    END IF;

    -- establecimiento
    IF NOT (OLD.establecimiento <=> NEW.establecimiento) THEN
        SET json_before = JSON_SET(json_before, '$.establecimiento', OLD.establecimiento);
        SET json_after  = JSON_SET(json_after,  '$.establecimiento', NEW.establecimiento);
        SET hubo_cambio = TRUE;
    END IF;

    -- direccion
    IF NOT (OLD.direccion <=> NEW.direccion) THEN
        SET json_before = JSON_SET(json_before, '$.direccion', OLD.direccion);
        SET json_after  = JSON_SET(json_after,  '$.direccion', NEW.direccion);
        SET hubo_cambio = TRUE;
    END IF;

    -- tipo
    IF NOT (OLD.tipo <=> NEW.tipo) THEN
        SET json_before = JSON_SET(json_before, '$.tipo', OLD.tipo);
        SET json_after  = JSON_SET(json_after,  '$.tipo', NEW.tipo);
        SET hubo_cambio = TRUE;
    END IF;

    -- pais
    IF NOT (OLD.pais <=> NEW.pais) THEN
        SET json_before = JSON_SET(json_before, '$.pais', OLD.pais);
        SET json_after  = JSON_SET(json_after,  '$.pais', NEW.pais);
        SET hubo_cambio = TRUE;
    END IF;

    -- municipio_id
    IF NOT (OLD.municipio_id <=> NEW.municipio_id) THEN
        SET json_before = JSON_SET(json_before, '$.municipio_id', OLD.municipio_id);
        SET json_after  = JSON_SET(json_after,  '$.municipio_id', NEW.municipio_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- Insertar solo si hubo cambios auditables
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'establecimientos',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;

");


        DB::unprepared("

CREATE TRIGGER au_lotes
AFTER UPDATE ON lotes
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- estado
    IF NOT (OLD.estado <=> NEW.estado) THEN
        SET json_before = JSON_SET(json_before, '$.estado', OLD.estado);
        SET json_after  = JSON_SET(json_after,  '$.estado', NEW.estado);
        SET hubo_cambio = TRUE;
    END IF;

    -- unidad_medida
    IF NOT (OLD.unidad_medida <=> NEW.unidad_medida) THEN
        SET json_before = JSON_SET(json_before, '$.unidad_medida', OLD.unidad_medida);
        SET json_after  = JSON_SET(json_after,  '$.unidad_medida', NEW.unidad_medida);
        SET hubo_cambio = TRUE;
    END IF;

    -- cantidad
    IF NOT (OLD.cantidad <=> NEW.cantidad) THEN
        SET json_before = JSON_SET(json_before, '$.cantidad', OLD.cantidad);
        SET json_after  = JSON_SET(json_after,  '$.cantidad', NEW.cantidad);
        SET hubo_cambio = TRUE;
    END IF;

    -- fecha_siembra
    IF NOT (OLD.fecha_siembra <=> NEW.fecha_siembra) THEN
        SET json_before = JSON_SET(json_before, '$.fecha_siembra', OLD.fecha_siembra);
        SET json_after  = JSON_SET(json_after,  '$.fecha_siembra', NEW.fecha_siembra);
        SET hubo_cambio = TRUE;
    END IF;

    -- fecha_cosecha
    IF NOT (OLD.fecha_cosecha <=> NEW.fecha_cosecha) THEN
        SET json_before = JSON_SET(json_before, '$.fecha_cosecha', OLD.fecha_cosecha);
        SET json_after  = JSON_SET(json_after,  '$.fecha_cosecha', NEW.fecha_cosecha);
        SET hubo_cambio = TRUE;
    END IF;

    -- path_foto
    IF NOT (OLD.path_foto <=> NEW.path_foto) THEN
        SET json_before = JSON_SET(json_before, '$.path_foto', OLD.path_foto);
        SET json_after  = JSON_SET(json_after,  '$.path_foto', NEW.path_foto);
        SET hubo_cambio = TRUE;
    END IF;

    -- persona_id
    IF NOT (OLD.persona_id <=> NEW.persona_id) THEN
        SET json_before = JSON_SET(json_before, '$.persona_id', OLD.persona_id);
        SET json_after  = JSON_SET(json_after,  '$.persona_id', NEW.persona_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- Insertar solo si hubo cambios auditables
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'lotes',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;
");


        DB::unprepared("
CREATE TRIGGER au_personas
AFTER UPDATE ON personas
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- nombres
    IF NOT (OLD.nombres <=> NEW.nombres) THEN
        SET json_before = JSON_SET(json_before, '$.nombres', OLD.nombres);
        SET json_after  = JSON_SET(json_after,  '$.nombres', NEW.nombres);
        SET hubo_cambio = TRUE;
    END IF;

    -- apellidos
    IF NOT (OLD.apellidos <=> NEW.apellidos) THEN
        SET json_before = JSON_SET(json_before, '$.apellidos', OLD.apellidos);
        SET json_after  = JSON_SET(json_after,  '$.apellidos', NEW.apellidos);
        SET hubo_cambio = TRUE;
    END IF;

    -- DUI
    IF NOT (OLD.DUI <=> NEW.DUI) THEN
        SET json_before = JSON_SET(json_before, '$.DUI', OLD.DUI);
        SET json_after  = JSON_SET(json_after,  '$.DUI', NEW.DUI);
        SET hubo_cambio = TRUE;
    END IF;

    -- direccion
    IF NOT (OLD.direccion <=> NEW.direccion) THEN
        SET json_before = JSON_SET(json_before, '$.direccion', OLD.direccion);
        SET json_after  = JSON_SET(json_after,  '$.direccion', NEW.direccion);
        SET hubo_cambio = TRUE;
    END IF;

    -- estado
    IF NOT (OLD.estado <=> NEW.estado) THEN
        SET json_before = JSON_SET(json_before, '$.estado', OLD.estado);
        SET json_after  = JSON_SET(json_after,  '$.estado', NEW.estado);
        SET hubo_cambio = TRUE;
    END IF;

    -- municipio_id
    IF NOT (OLD.municipio_id <=> NEW.municipio_id) THEN
        SET json_before = JSON_SET(json_before, '$.municipio_id', OLD.municipio_id);
        SET json_after  = JSON_SET(json_after,  '$.municipio_id', NEW.municipio_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- Insertar solo si hubo cambios auditables
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'personas',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;

");


        DB::unprepared("
CREATE TRIGGER au_tratamientos_lotes
AFTER UPDATE ON tratamientos_lotes
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- tratamiento_id
    IF NOT (OLD.tratamiento_id <=> NEW.tratamiento_id) THEN
        SET json_before = JSON_SET(json_before, '$.tratamiento_id', OLD.tratamiento_id);
        SET json_after  = JSON_SET(json_after,  '$.tratamiento_id', NEW.tratamiento_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- lote_id
    IF NOT (OLD.lote_id <=> NEW.lote_id) THEN
        SET json_before = JSON_SET(json_before, '$.lote_id', OLD.lote_id);
        SET json_after  = JSON_SET(json_after,  '$.lote_id', NEW.lote_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- estado
    IF NOT (OLD.estado <=> NEW.estado) THEN
        SET json_before = JSON_SET(json_before, '$.estado', OLD.estado);
        SET json_after  = JSON_SET(json_after,  '$.estado', NEW.estado);
        SET hubo_cambio = TRUE;
    END IF;

    -- fecha_aplicacion
    IF NOT (OLD.fecha_aplicacion <=> NEW.fecha_aplicacion) THEN
        SET json_before = JSON_SET(json_before, '$.fecha_aplicacion', OLD.fecha_aplicacion);
        SET json_after  = JSON_SET(json_after,  '$.fecha_aplicacion', NEW.fecha_aplicacion);
        SET hubo_cambio = TRUE;
    END IF;

    -- cantidad_aplicada
    IF NOT (OLD.cantidad_aplicada <=> NEW.cantidad_aplicada) THEN
        SET json_before = JSON_SET(json_before, '$.cantidad_aplicada', OLD.cantidad_aplicada);
        SET json_after  = JSON_SET(json_after,  '$.cantidad_aplicada', NEW.cantidad_aplicada);
        SET hubo_cambio = TRUE;
    END IF;

    -- unidad_medida
    IF NOT (OLD.unidad_medida <=> NEW.unidad_medida) THEN
        SET json_before = JSON_SET(json_before, '$.unidad_medida', OLD.unidad_medida);
        SET json_after  = JSON_SET(json_after,  '$.unidad_medida', NEW.unidad_medida);
        SET hubo_cambio = TRUE;
    END IF;

    -- Insertar auditoría solo si hubo cambios
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'tratamientos_lotes',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;

");

        DB::unprepared("
CREATE TRIGGER au_users
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- email
    IF NOT (OLD.email <=> NEW.email) THEN
        SET json_before = JSON_SET(json_before, '$.email', OLD.email);
        SET json_after  = JSON_SET(json_after,  '$.email', NEW.email);
        SET hubo_cambio = TRUE;
    END IF;

    -- email_verified_at
    IF NOT (OLD.email_verified_at <=> NEW.email_verified_at) THEN
        SET json_before = JSON_SET(json_before, '$.email_verified_at', OLD.email_verified_at);
        SET json_after  = JSON_SET(json_after,  '$.email_verified_at', NEW.email_verified_at);
        SET hubo_cambio = TRUE;
    END IF;

    -- id_persona
    IF NOT (OLD.id_persona <=> NEW.id_persona) THEN
        SET json_before = JSON_SET(json_before, '$.id_persona', OLD.id_persona);
        SET json_after  = JSON_SET(json_after,  '$.id_persona', NEW.id_persona);
        SET hubo_cambio = TRUE;
    END IF;

    -- estado
    IF NOT (OLD.estado <=> NEW.estado) THEN
        SET json_before = JSON_SET(json_before, '$.estado', OLD.estado);
        SET json_after  = JSON_SET(json_after,  '$.estado', NEW.estado);
        SET hubo_cambio = TRUE;
    END IF;

    -- Insertar auditoría solo si hubo cambios
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'users',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;

");

        DB::unprepared("
CREATE TRIGGER au_registro_inventarios
AFTER UPDATE ON registro_inventarios
FOR EACH ROW
BEGIN
    DECLARE json_before JSON DEFAULT JSON_OBJECT();
    DECLARE json_after  JSON DEFAULT JSON_OBJECT();
    DECLARE hubo_cambio BOOLEAN DEFAULT FALSE;

    -- inventario_id
    IF NOT (OLD.inventario_id <=> NEW.inventario_id) THEN
        SET json_before = JSON_SET(json_before, '$.inventario_id', OLD.inventario_id);
        SET json_after  = JSON_SET(json_after,  '$.inventario_id', NEW.inventario_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- cantidad_anterior
    IF NOT (OLD.cantidad_anterior <=> NEW.cantidad_anterior) THEN
        SET json_before = JSON_SET(json_before, '$.cantidad_anterior', OLD.cantidad_anterior);
        SET json_after  = JSON_SET(json_after,  '$.cantidad_anterior', NEW.cantidad_anterior);
        SET hubo_cambio = TRUE;
    END IF;

    -- cantidad_nueva
    IF NOT (OLD.cantidad_nueva <=> NEW.cantidad_nueva) THEN
        SET json_before = JSON_SET(json_before, '$.cantidad_nueva', OLD.cantidad_nueva);
        SET json_after  = JSON_SET(json_after,  '$.cantidad_nueva', NEW.cantidad_nueva);
        SET hubo_cambio = TRUE;
    END IF;

    -- tipo_cambio
    IF NOT (OLD.tipo_cambio <=> NEW.tipo_cambio) THEN
        SET json_before = JSON_SET(json_before, '$.tipo_cambio', OLD.tipo_cambio);
        SET json_after  = JSON_SET(json_after,  '$.tipo_cambio', NEW.tipo_cambio);
        SET hubo_cambio = TRUE;
    END IF;

    -- usuario_id
    IF NOT (OLD.usuario_id <=> NEW.usuario_id) THEN
        SET json_before = JSON_SET(json_before, '$.usuario_id', OLD.usuario_id);
        SET json_after  = JSON_SET(json_after,  '$.usuario_id', NEW.usuario_id);
        SET hubo_cambio = TRUE;
    END IF;

    -- Registrar solo si hubo cambios reales
    IF hubo_cambio THEN
        INSERT INTO bitacora_db(
            tabla,
            accion,
            registro_id,
            valores_antes,
            valores_despues,
            fecha_evento
        ) VALUES (
            'registro_inventarios',
            'UPDATE',
            OLD.id,
            json_before,
            json_after,
            CURRENT_TIMESTAMP
        );
    END IF;

END;

");
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   DB::unprepared("DROP TRIGGER IF EXISTS au_establecimientos");
        DB::unprepared("DROP TRIGGER IF EXISTS au_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS au_personas");
        DB::unprepared("DROP TRIGGER IF EXISTS au_tratamientos_lotes");
        DB::unprepared("DROP TRIGGER IF EXISTS au_users");
        DB::unprepared("DROP TRIGGER IF EXISTS au_registro_inventarios");
    }
};
