-- regantes-flojo.sql — Cuaderno de prácticas de Bases de Datos · UD5 · CP5.4, tarea (b)
-- Comunidad de regantes de la acequia de Valdecierzo. Datos de aula, ficticios.
-- Este guion SÍ se ejecuta, sin un solo error. Y aun así la base que crea tiene seis agujeros.

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS regantes_flojo;
CREATE DATABASE regantes_flojo;
USE regantes_flojo;

CREATE TABLE comuneros (
    num_comunero    INT PRIMARY KEY,
    nombre_comunero VARCHAR(60) NOT NULL,
    nif             CHAR(9) NOT NULL,
    movil           CHAR(9) NULL,
    fecha_alta      DATE NOT NULL
);

CREATE TABLE tomas (
    cod_toma  CHAR(3) PRIMARY KEY,
    acequia   VARCHAR(40) NOT NULL,
    caudal_ls DECIMAL(5,1) NOT NULL
);

CREATE TABLE parcelas (
    cod_parcela   CHAR(5) PRIMARY KEY,
    paraje        VARCHAR(40) NOT NULL,
    hectareas     DECIMAL(5,2) NOT NULL,
    sistema_riego ENUM('manta', 'aspersion', 'goteo') NOT NULL DEFAULT 'manta',
    num_comunero  INT NOT NULL,
    cod_toma      CHAR(3) NULL,
    CONSTRAINT fk_parcelas_comuneros
        FOREIGN KEY (num_comunero) REFERENCES comuneros (num_comunero)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_parcelas_tomas
        FOREIGN KEY (cod_toma) REFERENCES tomas (cod_toma)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE riegos (
    num_riego   INT PRIMARY KEY AUTO_INCREMENT,
    cod_parcela CHAR(5) NOT NULL,
    dia_riego   DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    duracion_h  DECIMAL(3,1) NULL,
    m3          INT NULL,
    CONSTRAINT chk_riegos_duracion CHECK (duracion_h > 0)
);

CREATE TABLE recibos (
    num_recibo  INT PRIMARY KEY AUTO_INCREMENT,
    cod_parcela CHAR(5) NOT NULL,
    anio        INT NOT NULL,
    importe     FLOAT NOT NULL,
    pagado      BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT fk_recibos_parcelas
        FOREIGN KEY (cod_parcela) REFERENCES parcelas (cod_parcela)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

INSERT INTO comuneros (num_comunero, nombre_comunero, nif, movil, fecha_alta) VALUES
(1, 'Pilar Abadía',   '00000001R', '600100101', '2015-03-02'),
(2, 'Ramón Lasierra', '00000002W', '600100102', '2015-03-02'),
(3, 'Inés Navarro',   '00000003A', NULL,        '2018-11-20'),
(4, 'Julián Sanz',    '00000004G', '600100104', '2021-02-15');

INSERT INTO tomas (cod_toma, acequia, caudal_ls) VALUES
('T01', 'Acequia Mayor',   40.0),
('T02', 'Acequia Mayor',   25.5);

INSERT INTO parcelas (cod_parcela, paraje, hectareas, sistema_riego, num_comunero, cod_toma) VALUES
('P-001', 'Valdecierzo',    3.50, 'manta',     1, 'T01'),
('P-002', 'Valdecierzo',    1.25, 'manta',     1, 'T01'),
('P-003', 'La Huerta Baja', 0.80, 'goteo',     2, 'T02'),
('P-006', 'Valdecara',      4.40, 'manta',     4, NULL);

INSERT INTO riegos (cod_parcela, dia_riego, hora_inicio, duracion_h, m3) VALUES
('P-001', '2026-06-02', '06:00:00', 4.0, 560),
('P-003', '2026-06-03', '07:30:00', 2.0, 95);

INSERT INTO recibos (cod_parcela, anio, importe, pagado) VALUES
('P-001', 2026, 252.35, TRUE),
('P-002', 2026,  90.10, FALSE),
('P-003', 2026,  57.65, TRUE);
