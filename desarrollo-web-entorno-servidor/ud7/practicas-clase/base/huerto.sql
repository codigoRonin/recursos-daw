-- huerto.sql — la base de datos de la Asociación de Huertos del Soto (datos de aula, ficticios)
-- Crea la base de datos, sus tres tablas y los datos de partida. Empieza borrándola: se puede cargar las veces que haga falta.
-- Lo ejecuta root; las prácticas entran con el usuario huerto.

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS huerto;
CREATE DATABASE huerto CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE huerto;

CREATE TABLE parcelas (
    ref        CHAR(3)           NOT NULL,
    zona       VARCHAR(20)       NOT NULL,
    superficie SMALLINT UNSIGNED NOT NULL,
    riego      ENUM('goteo', 'manta') NOT NULL,
    estado     ENUM('libre', 'adjudicada') NOT NULL DEFAULT 'libre',
    PRIMARY KEY (ref),
    CONSTRAINT ck_parcelas_superficie CHECK (superficie BETWEEN 20 AND 200)
) ENGINE=InnoDB;

CREATE TABLE hortelanos (
    id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(60)  NOT NULL,
    alta   DATE         NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_hortelanos_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE adjudicaciones (
    parcela_ref  CHAR(3)      NOT NULL,
    hortelano_id INT UNSIGNED NOT NULL,
    desde        DATE         NOT NULL,
    PRIMARY KEY (parcela_ref),
    CONSTRAINT fk_adjudicaciones_parcela   FOREIGN KEY (parcela_ref)  REFERENCES parcelas (ref),
    CONSTRAINT fk_adjudicaciones_hortelano FOREIGN KEY (hortelano_id) REFERENCES hortelanos (id)
) ENGINE=InnoDB;

INSERT INTO parcelas (ref, zona, superficie, riego, estado) VALUES
    ('H01', 'Ribera', 60,  'goteo', 'adjudicada'),
    ('H02', 'Ribera', 45,  'manta', 'libre'),
    ('H03', 'Eras',   80,  'goteo', 'adjudicada'),
    ('H04', 'Eras',   100, 'manta', 'adjudicada'),
    ('H05', 'Soto',   40,  'goteo', 'libre'),
    ('H06', 'Soto',   120, 'goteo', 'adjudicada'),
    ('H07', 'Soto',   55,  'manta', 'libre'),
    ('H08', 'Ribera', 90,  'goteo', 'adjudicada');

INSERT INTO hortelanos (id, nombre, alta) VALUES
    (1, 'Pilar Lacasa',   '2024-03-02'),
    (2, 'Ramón Ezquerra', '2024-03-02'),
    (3, 'Aurora Sancho',  '2025-01-18'),
    (4, 'Vicente Longás', '2025-02-08'),
    (5, 'Carmen Bernal',  '2026-09-12'),
    (6, 'Jesús Navarro',  '2026-10-03');

INSERT INTO adjudicaciones (parcela_ref, hortelano_id, desde) VALUES
    ('H01', 1, '2024-03-09'),
    ('H03', 2, '2024-03-09'),
    ('H04', 3, '2025-02-01'),
    ('H06', 4, '2025-02-15'),
    ('H08', 1, '2025-11-08');
