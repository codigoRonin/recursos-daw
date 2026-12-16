-- regantes-roto.sql — Cuaderno de prácticas de Bases de Datos · UD5 · CP5.4, tarea (a)
-- Comunidad de regantes de la acequia de Valdecierzo.
-- Este guion NO se ejecuta: tiene cinco errores. Arréglalos de uno en uno, en el orden en que salen.

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS regantes_roto;
CREATE DATABASE regantes_roto;
USE regantes_roto;

CREATE TABLE comuneros (
    num_comunero    INT PRIMARY KEY,
    nombre_comunero VARCHAR(60) NOT NULL,
    nif             CHAR(9) NOT NULL UNIQUE,
    movil           CHAR(9) NULL,
    fecha_alta      DATE NOT NULL,
);

CREATE TABLE parcelas (
    cod_parcela   CHAR(5) PRIMARY KEY,
    paraje        VARCHAR(40) NOT NULL,
    hectareas     DECIMAL(5,2) NOT NULL,
    sistema_riego ENUM('manta', 'aspersion', 'goteo') NOT NULL DEFAULT 'manta',
    num_comunero  INT NOT NULL,
    cod_toma      CHAR(3) NOT NULL,
    CONSTRAINT fk_parcelas_comuneros
        FOREIGN KEY (num_comunero) REFERENCES comuneros (num_comunero)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_parcelas_tomas
        FOREIGN KEY (cod_toma) REFERENCES tomas (cod_toma)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE tomas (
    cod_toma  CHAR(3) PRIMARY KEY,
    acequia   VARCHAR(40) NOT NULL,
    caudal_ls DECIMAL(5,1) NOT NULL
);

CREATE TABLE riegos (
    num_riego   INT PRIMARY KEY AUTO_INCREMENT,
    cod_parcela INT NOT NULL,
    dia_riego   DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    duracion_h  DECIMAL(3,1) NOT NULL,
    m3          INT NULL,
    CONSTRAINT fk_riegos_parcelas
        FOREIGN KEY (cod_parcela) REFERENCES parcelas (cod_parcela)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE recibos (
    cod_parcela CHAR(5) PRIMARY KEY,
    anio        INT PRIMARY KEY,
    importe     DECIMAL(7,2) NOT NULL,
    pagado      BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT fk_recibos_parcelas
        FOREIGN KEY (cod_parcela) REFERENCES parcelas (cod_parcela)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);
