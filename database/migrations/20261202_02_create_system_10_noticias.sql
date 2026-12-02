-- Módulo público de noticias.
-- Los recursos asociados se almacenan en system_09_archivero.rela_system_10.

CREATE TABLE system_10_noticias (
    id_system_10 INT(11) NOT NULL AUTO_INCREMENT,
    rela_system_06 INT(11) NULL DEFAULT NULL COMMENT 'Sala o portal propietario',
    rela_system_03 INT(11) NULL DEFAULT NULL COMMENT 'Usuario autor',
    system_10_fecha DATE NOT NULL,
    system_10_hora TIME NOT NULL,
    system_10_volanta VARCHAR(120) NOT NULL DEFAULT '',
    system_10_titulo VARCHAR(240) NOT NULL,
    system_10_bajada TEXT NOT NULL,
    system_10_texto LONGTEXT NOT NULL,
    system_10_seccion VARCHAR(120) NOT NULL DEFAULT '',
    system_10_publicacion DATETIME NULL DEFAULT NULL,
    system_10_destacada TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
    system_10_posicion INT UNSIGNED NOT NULL DEFAULT 0,
    system_10_estado TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=borrador, 1=publicada, 2=archivada',
    system_10_checked BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_system_10),
    INDEX idx_system_10_rela_system_06 (rela_system_06),
    INDEX idx_system_10_rela_system_03 (rela_system_03),
    INDEX idx_system_10_estado_publicacion (system_10_estado, system_10_publicacion),
    INDEX idx_system_10_destacada_posicion (system_10_destacada, system_10_posicion),
    INDEX idx_system_10_seccion (system_10_seccion),
    UNIQUE INDEX uk_system_10_checked (system_10_checked),
    CONSTRAINT fk_system_10_rela_system_06
        FOREIGN KEY (rela_system_06) REFERENCES system_06_sala (id_system_06)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_system_10_rela_system_03
        FOREIGN KEY (rela_system_03) REFERENCES system_03_usuarios (id_system_03)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  ROW_FORMAT=DYNAMIC;

ALTER TABLE system_09_archivero
    ADD CONSTRAINT fk_system_09_rela_system_10
        FOREIGN KEY (rela_system_10) REFERENCES system_10_noticias (id_system_10)
        ON UPDATE CASCADE ON DELETE SET NULL;
