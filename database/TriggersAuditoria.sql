CREATE TABLE bitacora_db (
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
) ENGINE=InnoDB;

-- =========================================================
-- TRIGGERS
-- =========================================================

DELIMITER $$

-- ================= ESTABLECIMIENTOS =================

CREATE TRIGGER bi_establecimientos
BEFORE INSERT ON establecimientos
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id, fecha_evento
    ) VALUES (
        'establecimientos',
        'INSERT',
        NULL,
        NOW()
    );
END$$

CREATE TRIGGER bu_establecimientos
BEFORE UPDATE ON establecimientos
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'establecimientos',
        'UPDATE',
        OLD.id,
        JSON_OBJECT(
            'estado', OLD.estado,
            'direccion', OLD.direccion
        ),
        JSON_OBJECT(
            'estado', NEW.estado,
            'direccion', NEW.direccion
        ),
        NOW()
    );
END$$

-- ================= LOTES =================

CREATE TRIGGER bi_lotes
BEFORE INSERT ON lotes
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (tabla, accion, fecha_evento)
    VALUES ('lotes','INSERT',NOW());
END$$

CREATE TRIGGER bu_lotes
BEFORE UPDATE ON lotes
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'lotes',
        'UPDATE',
        OLD.id,
        JSON_OBJECT(
            'estado', OLD.estado,
            'cantidad', OLD.cantidad
        ),
        JSON_OBJECT(
            'estado', NEW.estado,
            'cantidad', NEW.cantidad
        ),
        NOW()
    );
END$$

-- ================= PERSONAS =================

CREATE TRIGGER bi_personas
BEFORE INSERT ON personas
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (tabla, accion, fecha_evento)
    VALUES ('personas','INSERT',NOW());
END$$

CREATE TRIGGER bu_personas
BEFORE UPDATE ON personas
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'personas',
        'UPDATE',
        OLD.id,
        JSON_OBJECT('estado', OLD.estado),
        JSON_OBJECT('estado', NEW.estado),
        NOW()
    );
END$$

-- ================= TRATAMIENTOS LOTES =================

CREATE TRIGGER bi_tratamientos_lotes
BEFORE INSERT ON tratamientos_lotes
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (tabla, accion, fecha_evento)
    VALUES ('tratamientos_lotes','INSERT',NOW());
END$$

CREATE TRIGGER bu_tratamientos_lotes
BEFORE UPDATE ON tratamientos_lotes
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'tratamientos_lotes',
        'UPDATE',
        OLD.id,
        JSON_OBJECT(
            'estado', OLD.estado,
            'cantidad_aplicada', OLD.cantidad_aplicada
        ),
        JSON_OBJECT(
            'estado', NEW.estado,
            'cantidad_aplicada', NEW.cantidad_aplicada
        ),
        NOW()
    );
END$$

-- ================= USERS =================

CREATE TRIGGER bi_users
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (tabla, accion, fecha_evento)
    VALUES ('users','INSERT',NOW());
END$$

CREATE TRIGGER bu_users
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'users',
        'UPDATE',
        OLD.id,
        JSON_OBJECT(
            'estado', OLD.estado,
            'email', OLD.email
        ),
        JSON_OBJECT(
            'estado', NEW.estado,
            'email', NEW.email
        ),
        NOW()
    );
END$$

-- ================= USUARIOS PERMISOS =================

CREATE TRIGGER bi_usuarios_permisos
BEFORE INSERT ON usuarios_permisos
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (tabla, accion, fecha_evento)
    VALUES ('usuarios_permisos','INSERT',NOW());
END$$

CREATE TRIGGER bu_usuarios_permisos
BEFORE UPDATE ON usuarios_permisos
FOR EACH ROW
BEGIN
    INSERT INTO bitacora_db (
        tabla, accion, registro_id,
        valores_antes, valores_despues,
        fecha_evento
    ) VALUES (
        'usuarios_permisos',
        'UPDATE',
        OLD.id,
        JSON_OBJECT('estado', OLD.estado),
        JSON_OBJECT('estado', NEW.estado),
        NOW()
    );
END$$

-- ================= INVENTARIOS =================

CREATE TRIGGER bi_registro_inventarios
BEFORE INSERT ON registro_inventarios
FOR EACH ROW
BEGIN
    DECLARE stock_actual DECIMAL(10,2);

    SELECT cantidad_actual
    INTO stock_actual
    FROM inventarios
    WHERE producto_id = NEW.producto_id
      AND local_id = NEW.local_id
    FOR UPDATE;

    IF stock_actual IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Inventario no existe';
    END IF;

    IF stock_actual < NEW.cantidad THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stock insuficiente';
    END IF;
END$$

CREATE TRIGGER ai_registro_inventarios
AFTER INSERT ON registro_inventarios
FOR EACH ROW
BEGIN
    UPDATE inventarios
    SET cantidad_actual = cantidad_actual - NEW.cantidad
    WHERE producto_id = NEW.producto_id
      AND local_id = NEW.local_id;
END$$

CREATE TRIGGER bi_movimientos_inventarios
BEFORE INSERT ON movimientos_inventarios
FOR EACH ROW
BEGIN
    DECLARE stock_origen DECIMAL(10,2);

    IF NEW.tipo IN ('SALIDA','TRASLADO') THEN
        SELECT cantidad_actual
        INTO stock_origen
        FROM inventarios
        WHERE producto_id = NEW.producto_id
          AND local_id = NEW.local_origen_id
        FOR UPDATE;

        IF stock_origen < NEW.cantidad THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Stock insuficiente en origen';
        END IF;
    END IF;
END$$

CREATE TRIGGER ai_movimientos_inventarios
AFTER INSERT ON movimientos_inventarios
FOR EACH ROW
BEGIN
    IF NEW.tipo = 'ENTRADA' THEN
        UPDATE inventarios
        SET cantidad_actual = cantidad_actual + NEW.cantidad
        WHERE producto_id = NEW.producto_id
          AND local_id = NEW.local_destino_id;
    END IF;

    IF NEW.tipo = 'SALIDA' THEN
        UPDATE inventarios
        SET cantidad_actual = cantidad_actual - NEW.cantidad
        WHERE producto_id = NEW.producto_id
          AND local_id = NEW.local_origen_id;
    END IF;

    IF NEW.tipo = 'TRASLADO' THEN
        UPDATE inventarios
        SET cantidad_actual = cantidad_actual - NEW.cantidad
        WHERE producto_id = NEW.producto_id
          AND local_id = NEW.local_origen_id;

        UPDATE inventarios
        SET cantidad_actual = cantidad_actual + NEW.cantidad
        WHERE producto_id = NEW.producto_id
          AND local_id = NEW.local_destino_id;
    END IF;
END$$

DELIMITER ;
