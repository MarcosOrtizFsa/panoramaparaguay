-- Normalización inicial del repositorio central de recursos.
-- Las relaciones son opcionales porque un recurso puede pertenecer a distintos módulos.

ALTER TABLE system_09_archivero
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    MODIFY rela_system_06 INT(11) NULL DEFAULT NULL,
    MODIFY rela_system_03 INT(11) NULL DEFAULT NULL,
    MODIFY rela_system_04 INT(11) NULL DEFAULT NULL,
    MODIFY rela_system_10 INT(11) NULL DEFAULT NULL,
    MODIFY system_09_tipo TINYINT UNSIGNED NOT NULL COMMENT '1=imagen, 2=archivo, 3=csv, 4=url, 5=contenido embebido',
    MODIFY system_09_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    MODIFY system_09_destacado TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
    MODIFY system_09_descargado INT UNSIGNED NOT NULL DEFAULT 0,
    MODIFY system_09_posicion INT UNSIGNED NOT NULL DEFAULT 0,
    MODIFY system_09_estado TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
    MODIFY system_09_checked BIGINT UNSIGNED NOT NULL,
    ADD COLUMN system_09_url VARCHAR(2048) NOT NULL DEFAULT '' AFTER system_09_archivo,
    ADD INDEX idx_system_09_rela_system_06 (rela_system_06),
    ADD INDEX idx_system_09_rela_system_03 (rela_system_03),
    ADD INDEX idx_system_09_rela_system_04 (rela_system_04),
    ADD INDEX idx_system_09_rela_system_10 (rela_system_10),
    ADD INDEX idx_system_09_tipo_estado (system_09_tipo, system_09_estado),
    ADD INDEX idx_system_09_album_posicion (system_09_album, system_09_posicion),
    ADD CONSTRAINT fk_system_09_rela_system_06
        FOREIGN KEY (rela_system_06) REFERENCES system_06_sala (id_system_06)
        ON UPDATE CASCADE ON DELETE SET NULL,
    ADD CONSTRAINT fk_system_09_rela_system_03
        FOREIGN KEY (rela_system_03) REFERENCES system_03_usuarios (id_system_03)
        ON UPDATE CASCADE ON DELETE SET NULL,
    ADD CONSTRAINT fk_system_09_rela_system_04
        FOREIGN KEY (rela_system_04) REFERENCES system_04_perfil (id_system_04)
        ON UPDATE CASCADE ON DELETE SET NULL;

-- rela_system_10 queda indexada. Su clave foránea se agregará cuando exista
-- system_10_noticias, evitando crear una dependencia hacia una tabla inexistente.
