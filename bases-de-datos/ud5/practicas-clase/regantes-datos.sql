-- regantes-datos.sql — Cuaderno de prácticas de Bases de Datos · UD5
-- Comunidad de regantes de la acequia de Valdecierzo. Datos de aula, ficticios.
-- Mete las filas en las seis tablas de la base `regantes`. Ejecútalo entero DESPUÉS de tu guion:
-- necesita las tablas vacías y con los nombres de tabla y de columna del enunciado.

SET NAMES utf8mb4;
USE regantes;

INSERT INTO comuneros (num_comunero, nombre_comunero, nif, movil, fecha_alta) VALUES
(1, 'Pilar Abadía',   '00000001R', '600100101', '2015-03-02'),
(2, 'Ramón Lasierra', '00000002W', '600100102', '2015-03-02'),
(3, 'Inés Navarro',   '00000003A', NULL,        '2018-11-20'),
(4, 'Julián Sanz',    '00000004G', '600100104', '2021-02-15'),
(5, 'Nuria Longás',   '00000005M', '600100105', '2025-09-01');

INSERT INTO tomas (cod_toma, acequia, caudal_ls) VALUES
('T01', 'Acequia Mayor',   40.0),
('T02', 'Acequia Mayor',   25.5),
('T03', 'Brazal de Valdecierzo', 18.0);

INSERT INTO parcelas (cod_parcela, paraje, hectareas, sistema_riego, num_comunero, cod_toma) VALUES
('P-001', 'Valdecierzo',    3.50, 'manta',     1, 'T01'),
('P-002', 'Valdecierzo',    1.25, 'manta',     1, 'T01'),
('P-003', 'La Huerta Baja', 0.80, 'goteo',     2, 'T02'),
('P-004', 'La Huerta Baja', 2.10, 'aspersion', 2, 'T02'),
('P-005', 'Valdecara',      6.00, 'aspersion', 3, 'T03'),
('P-006', 'Valdecara',      4.40, 'manta',     4, NULL);

INSERT INTO riegos (cod_parcela, dia_riego, hora_inicio, duracion_h, m3) VALUES
('P-001', '2026-06-02', '06:00:00', 4.0, 560),
('P-001', '2026-06-16', '06:00:00', 4.0, 548),
('P-002', '2026-06-02', '10:00:00', 1.5, 210),
('P-003', '2026-06-03', '07:30:00', 2.0, 95),
('P-004', '2026-06-03', '09:30:00', 3.0, 270),
('P-004', '2026-06-17', '09:30:00', 3.0, NULL),
('P-005', '2026-06-04', '05:00:00', 6.5, 410),
('P-005', '2026-06-18', '05:00:00', 6.5, NULL);

INSERT INTO recibos (cod_parcela, anio, importe, pagado) VALUES
('P-001', 2025, 245.00, TRUE),
('P-001', 2026, 252.35, TRUE),
('P-002', 2026,  90.10, FALSE),
('P-003', 2026,  57.65, TRUE),
('P-004', 2026, 151.40, FALSE),
('P-005', 2026, 432.00, FALSE);

INSERT INTO autorizados (cod_parcela, num_comunero, desde) VALUES
('P-006', 5, '2025-09-01'),
('P-002', 3, '2026-01-10');
