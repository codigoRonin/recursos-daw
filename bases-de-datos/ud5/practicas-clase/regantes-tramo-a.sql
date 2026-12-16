-- regantes-tramo-a.sql — Cuaderno de prácticas de Bases de Datos · UD5
-- Comunidad de regantes de la acequia de Valdecierzo. Datos de aula, ficticios.
-- Punto de partida de la CP5.2: las tres tablas de la CP5.1, todavía sin relacionar, con algunas filas.
-- Se puede ejecutar tantas veces como haga falta: cada vez deja la base como al principio.

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS regantes;
CREATE DATABASE regantes;
USE regantes;

CREATE TABLE comuneros (
    num_comunero    INT PRIMARY KEY,
    nombre_comunero VARCHAR(60) NOT NULL,
    nif             CHAR(9) NOT NULL UNIQUE,
    movil           CHAR(9) NULL,
    fecha_alta      DATE NOT NULL
);

CREATE TABLE tomas (
    cod_toma  CHAR(3) PRIMARY KEY,
    acequia   VARCHAR(40) NOT NULL,
    caudal_ls DECIMAL(5,1) NOT NULL
);

CREATE TABLE recibos (
    cod_parcela CHAR(5),
    anio        INT,
    importe     DECIMAL(7,2) NOT NULL,
    pagado      BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (cod_parcela, anio)
);

INSERT INTO comuneros (num_comunero, nombre_comunero, nif, movil, fecha_alta) VALUES
(1, 'Pilar Abadía',   '00000001R', '600100101', '2015-03-02'),
(2, 'Ramón Lasierra', '00000002W', '600100102', '2015-03-02'),
(3, 'Inés Navarro',   '00000003A', NULL,        '2018-11-20');

INSERT INTO tomas (cod_toma, acequia, caudal_ls) VALUES
('T01', 'Acequia Mayor',   40.0),
('T02', 'Acequia Mayor',   25.5),
('T03', 'Brazal de Valdecierzo', 18.0);

INSERT INTO recibos (cod_parcela, anio, importe, pagado) VALUES
('P-001', 2025, 245.00, TRUE),
('P-001', 2026, 252.35, TRUE),
('P-002', 2026,  90.10, FALSE);
