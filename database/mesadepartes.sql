-- Base de datos de Mesa de Partes
-- Importar en phpMyAdmin (pestaña "Importar") o con:  mysql -u root < database/mesadepartes.sql

CREATE DATABASE IF NOT EXISTS mesadepartes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mesadepartes;

CREATE TABLE IF NOT EXISTS tm_usuario (
    usu_id      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    usu_nomape  VARCHAR(150)  NOT NULL,
    usu_correo  VARCHAR(150)  NOT NULL,
    usu_pass    VARCHAR(255)  NOT NULL COMMENT 'Hash generado con password_hash(), nunca texto plano',
    fech_crea   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (usu_id),
    UNIQUE KEY uk_usu_correo (usu_correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
