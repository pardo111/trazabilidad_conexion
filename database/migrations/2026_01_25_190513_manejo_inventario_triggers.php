<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   //edita del inventario de donde salio y de donde va a caer
        //necesito que verifique que tipo es el que provee
        // , que inserte en codigo,
        //  necesito que cree el codigo 
        DB::unprepared("
        CREATE TRIGGER au_registrar_inventario_movimientos_inventarios
            AFTER UPDATE ON movimientos_inventarios
            FOR EACH ROW
            BEGIN



                -- solo si el estado cambió a completado
                IF OLD.estado <> 'completado' AND NEW.estado = 'completado' THEN

                    -- SALIDA o TRASLADO: descontar del origen
                    IF NEW.tipo_movimiento IN ('SALIDA','TRASLADO') THEN
                        UPDATE inventarios
                        SET cantidad_actual = cantidad_actual - NEW.cantidad_movida,
                            updated_at = NOW()
                        WHERE lote_id = NEW.lote_id
                        AND establecimiento_id = NEW.establecimiento_origen_id
                        AND estado = 'activo';
                    END IF;

                    -- ENTRADA o TRASLADO: sumar al destino
                    IF NEW.tipo_movimiento IN ('ENTRADA','TRASLADO') THEN
                        UPDATE inventarios
                        SET cantidad_actual = cantidad_actual + NEW.cantidad_movida,
                            updated_at = NOW()
                        WHERE lote_id = NEW.lote_id
                        AND establecimiento_id = NEW.establecimiento_destino_id
                        AND estado = 'activo';
                    END IF;

                END IF;
            END;

        ");
        //me resta del registro inventarios por descarte u otro motivo
        DB::unprepared("
        CREATE TRIGGER ai_registrar_inventario_registro_inventarios
        AFTER INSERT ON registro_inventarios
        FOR EACH ROW
        BEGIN
            DECLARE diferencia DECIMAL(8,2);

            SET diferencia = NEW.cantidad_nueva - NEW.cantidad_anterior;

            -- aplicar diferencia al inventario
            UPDATE inventarios
            SET cantidad_actual = cantidad_actual + diferencia,
                updated_at = NOW()
            WHERE id = NEW.inventario_id
            AND estado = 'activo';
        END;

        ");

        // revisa que si se pueda restar
        DB::unprepared("
        CREATE TRIGGER bu_registrar_inventario_inventarios
        BEFORE UPDATE ON inventarios
        FOR EACH ROW
        BEGIN
            IF NEW.cantidad_actual < 0 THEN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Inventario insuficiente';
            END IF;
        END;

        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS bu_registrar_inventario_inventarios");
        DB::unprepared("DROP TRIGGER IF EXISTS au_registrar_inventario_movimientos_inventarios");
        DB::unprepared("DROP TRIGGER IF EXISTS ai_registrar_inventario_registro_inventarios");
        }
};
