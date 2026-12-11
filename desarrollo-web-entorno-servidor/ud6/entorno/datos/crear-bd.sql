-- datos/crear-bd.sql — la base de datos del Club de Montaña Os Ibones (datos de aula, ficticios)
-- Crea la base de datos, sus tres tablas y los datos de partida. Se puede ejecutar las veces que haga falta:
-- empieza borrando la base de datos, así que siempre deja lo mismo. Lo ejecuta root; la aplicación entra con otro usuario.

SET NAMES utf8mb4;   -- este fichero está en UTF-8: sin esta línea, según con qué programa se cargue, «Cañón» se guarda mal

DROP DATABASE IF EXISTS club;
CREATE DATABASE club CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE club;

CREATE TABLE usuarios (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(30)  NOT NULL,
    nombre  VARCHAR(60)  NOT NULL,
    correo  VARCHAR(120) NOT NULL,
    rol     ENUM('socio', 'monitor', 'administracion') NOT NULL DEFAULT 'socio',
    hash    VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_usuario (usuario)
) ENGINE=InnoDB;

CREATE TABLE salidas (
    id         INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    nombre     VARCHAR(80)       NOT NULL,
    fecha      DATE              NOT NULL,
    dificultad ENUM('baja', 'media', 'alta') NOT NULL,
    plazas     SMALLINT UNSIGNED NOT NULL,
    inscritos  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    CONSTRAINT ck_salidas_plazas    CHECK (plazas >= 1),
    CONSTRAINT ck_salidas_inscritos CHECK (inscritos <= plazas)
) ENGINE=InnoDB;

CREATE TABLE inscripciones (
    salida_id   INT UNSIGNED NOT NULL,
    usuario_id  INT UNSIGNED NOT NULL,
    apuntado_el DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (salida_id, usuario_id),
    CONSTRAINT fk_inscripciones_salida  FOREIGN KEY (salida_id)  REFERENCES salidas (id),
    CONSTRAINT fk_inscripciones_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB;

INSERT INTO usuarios (id, usuario, nombre, correo, rol, hash) VALUES
    (1, 'lucia.ramos', 'Lucía Ramos', 'lucia.ramos@example.org', 'socio', '$2y$10$pl.c1VhKXo9QiPWHKOUH1OeIaq3s.UCkJ5zRED/O7d5uqkLA4OXv.'),
    (2, 'jorge.aisa', 'Jorge Aísa', 'jorge.aisa@example.org', 'socio', '$2y$10$impfV8UY664moovFCu5xn.igHl1D/OCo7byCOB0i41XDSlKWlkzvm'),
    (3, 'marta.gil', 'Marta Gil', 'marta.gil@example.org', 'socio', '$2y$10$WtvhPcn8HremLB/B5bwu8OBr7uU/19HoWuL5hW18IhvmIAf.CR0Lq'),
    (4, 'pablo.lobera', 'Pablo Lobera', 'pablo.lobera@example.org', 'socio', '$2y$10$bui2NXhvYeZKGX2Vbxs59.PSKhYCDVEzBrcD858zhi1vK.Jx9ajbW'),
    (5, 'nuria.sanz', 'Nuria Sanz', 'nuria.sanz@example.org', 'socio', '$2y$10$fNYUjW1KLmygJOlvwwobMugaVjQc4BEy2DB5OppjnAjEsiv4BPVEu'),
    (6, 'carlos.mur', 'Carlos Mur', 'carlos.mur@example.org', 'monitor', '$2y$10$4rim0MTSGUHKIzKT2QoQperBrQyCdsToiAIw4JDZ94Sn6f24VoioW'),
    (7, 'elena.pueyo', 'Elena Pueyo', 'elena.pueyo@example.org', 'monitor', '$2y$10$ZAUNj5v2HCQjO2jThLx3Suyg5dm0EFvmD9grj3uUaKy./4MfMkr9e'),
    (8, 'junta', 'Junta directiva', 'junta@example.org', 'administracion', '$2y$10$XXmfvGef4XcaKV.vZXBS3ezsMttVxPqSWeOWGCwchZdrHadRLk3EC');

INSERT INTO salidas (nombre, fecha, dificultad, plazas, inscritos) VALUES
    ('Ibón de Estanés', '2026-10-04', 'media', 20, 17),
    ('Peña Oroel', '2026-10-11', 'baja', 25, 25),
    ('Cañón de Añisclo', '2026-10-18', 'alta', 15, 9),
    ('San Juan de la Peña', '2026-10-25', 'baja', 30, 12),
    ('Ibones de Anayet', '2026-11-08', 'alta', 12, 12),
    ('Mallos de Riglos', '2026-11-15', 'media', 18, 5),
    ('Cañón del Vero', '2026-11-22', 'media', 20, 14),
    ('Basa de la Mora (Ibón de Plan)', '2026-11-29', 'media', 16, 16),
    ('Moncayo por Agramonte', '2026-12-06', 'alta', 14, 3),
    ('Salto de Bierge y pasarelas del Vero', '2026-12-13', 'baja', 28, 21),
    ('Peña Foratata', '2026-12-20', 'alta', 10, 4),
    ('Belén montañero en Oroel', '2026-12-27', 'baja', 35, 8);
