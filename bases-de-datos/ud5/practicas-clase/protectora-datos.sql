-- protectora-datos.sql — Cuaderno de prácticas de Bases de Datos · UD5 · CP5.6
-- Protectora comarcal de animales. Datos de aula, ficticios.
-- Ejecútalo entero DESPUÉS de tu guion: necesita las cuatro tablas vacías, con los nombres del enunciado.

SET NAMES utf8mb4;
USE protectora;

INSERT INTO familias (num_familia, nombre_contacto, movil_contacto, localidad) VALUES
(1, 'Carmen Ezquerra', '600200201', 'Tauste'),
(2, 'Óscar Bernad',    '600200202', 'Ejea de los Caballeros'),
(3, 'Elena Used',      '600200203', 'Pradilla de Ebro');

INSERT INTO animales (nombre_animal, especie, fecha_entrada, chip, num_padrino) VALUES
('Trufa', 'perro', '2026-09-14', '941000000000001', 3),
('Miga',  'gato',  '2026-10-02', NULL,              NULL),
('Roble', 'perro', '2026-11-20', '941000000000003', NULL);

INSERT INTO acogidas (cod_animal, num_familia, desde, hasta) VALUES
(1, 1, '2026-09-20', '2026-10-31'),
(1, 2, '2026-11-05', NULL),
(2, 1, '2026-11-10', NULL);

INSERT INTO revisiones (cod_animal, num_revision, fecha_revision, peso_kg, observaciones) VALUES
(1, 1, '2026-09-15', 18.4, 'Vacunada'),
(1, 2, '2026-11-04', 19.1, NULL),
(2, 1, '2026-10-03',  3.2, 'Desparasitada');
