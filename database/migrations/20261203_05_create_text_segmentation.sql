-- Segmentación jerárquica del contenido de system_10_noticias.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE system_11_modo_texto (
    id_system_11 INT(11) NOT NULL AUTO_INCREMENT,
    rela_system_06 INT(11) NULL DEFAULT NULL COMMENT 'Sala o plataforma propietaria',
    system_11_modo VARCHAR(120) NOT NULL,
    system_11_orden INT UNSIGNED NOT NULL DEFAULT 0,
    system_11_estado TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
    system_11_checked BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_system_11),
    UNIQUE INDEX uk_system_11_sala_modo (rela_system_06, system_11_modo),
    INDEX idx_system_11_estado_orden (system_11_estado, system_11_orden),
    CONSTRAINT fk_system_11_rela_system_06
        FOREIGN KEY (rela_system_06) REFERENCES system_06_sala (id_system_06)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

CREATE TABLE system_12_seccion_texto (
    id_system_12 INT(11) NOT NULL AUTO_INCREMENT,
    rela_system_11 INT(11) NOT NULL,
    system_12_seccion VARCHAR(120) NOT NULL,
    system_12_orden INT UNSIGNED NOT NULL DEFAULT 0,
    system_12_estado TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
    system_12_checked BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_system_12),
    UNIQUE INDEX uk_system_12_modo_seccion (rela_system_11, system_12_seccion),
    INDEX idx_system_12_estado_orden (system_12_estado, system_12_orden),
    CONSTRAINT fk_system_12_rela_system_11
        FOREIGN KEY (rela_system_11) REFERENCES system_11_modo_texto (id_system_11)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

INSERT INTO system_11_modo_texto
(rela_system_06, system_11_modo, system_11_orden, system_11_estado, system_11_checked)
VALUES
(1, 'Institucional', 1, 1, 202612030101),
(1, 'Informativo', 2, 1, 202612030102);

SET @modo_institucional = (SELECT id_system_11 FROM system_11_modo_texto WHERE rela_system_06=1 AND system_11_modo='Institucional');
SET @modo_informativo = (SELECT id_system_11 FROM system_11_modo_texto WHERE rela_system_06=1 AND system_11_modo='Informativo');

INSERT INTO system_12_seccion_texto
(rela_system_11, system_12_seccion, system_12_orden, system_12_estado, system_12_checked)
VALUES
(@modo_institucional, 'Institucional', 1, 1, 202612030201),
(@modo_institucional, 'Autoridades', 2, 1, 202612030202),
(@modo_institucional, 'Historia', 3, 1, 202612030203),
(@modo_institucional, 'Misión y visión', 4, 1, 202612030204),
(@modo_institucional, 'Transparencia', 5, 1, 202612030205),
(@modo_informativo, 'Noticia', 1, 1, 202612030206),
(@modo_informativo, 'Novedades', 2, 1, 202612030207),
(@modo_informativo, 'Opinión', 3, 1, 202612030208),
(@modo_informativo, 'Editorial', 4, 1, 202612030209),
(@modo_informativo, 'Sociedad', 5, 1, 202612030210),
(@modo_informativo, 'Economía', 6, 1, 202612030211),
(@modo_informativo, 'Cultura', 7, 1, 202612030212);

ALTER TABLE system_10_noticias
    ADD COLUMN rela_system_11 INT(11) NULL DEFAULT NULL AFTER rela_system_03,
    ADD COLUMN rela_system_12 INT(11) NULL DEFAULT NULL AFTER rela_system_11,
    ADD INDEX idx_system_10_rela_system_11 (rela_system_11),
    ADD INDEX idx_system_10_rela_system_12 (rela_system_12),
    ADD CONSTRAINT fk_system_10_rela_system_11
        FOREIGN KEY (rela_system_11) REFERENCES system_11_modo_texto (id_system_11)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    ADD CONSTRAINT fk_system_10_rela_system_12
        FOREIGN KEY (rela_system_12) REFERENCES system_12_seccion_texto (id_system_12)
        ON UPDATE CASCADE ON DELETE RESTRICT;

UPDATE system_10_noticias n
JOIN system_12_seccion_texto s ON s.system_12_seccion = n.system_10_seccion
SET n.rela_system_11 = s.rela_system_11,
    n.rela_system_12 = s.id_system_12;

UPDATE system_10_noticias
SET rela_system_11 = @modo_informativo,
    rela_system_12 = (SELECT id_system_12 FROM system_12_seccion_texto WHERE rela_system_11=@modo_informativo AND system_12_seccion='Noticia')
WHERE rela_system_11 IS NULL OR rela_system_12 IS NULL;

ALTER TABLE system_10_noticias
    MODIFY rela_system_11 INT(11) NOT NULL,
    MODIFY rela_system_12 INT(11) NOT NULL;

-- system_10_seccion se conserva temporalmente para compatibilidad con código
-- legado. Las nuevas lecturas y escrituras usan rela_system_11/rela_system_12.
