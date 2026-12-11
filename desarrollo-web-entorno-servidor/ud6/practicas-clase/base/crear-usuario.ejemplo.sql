-- crear-usuario.ejemplo.sql — el usuario con el que entran las prácticas del cuaderno de la UD6
-- Cópialo como crear-usuario.sql, escribe una contraseña en la copia y cárgala como root.
-- Puede leer y escribir filas de la base de datos huerto, y nada más.

CREATE USER IF NOT EXISTS 'huerto'@'localhost' IDENTIFIED BY 'ESCRIBE-AQUI-TU-CONTRASEÑA';
GRANT SELECT, INSERT, UPDATE, DELETE ON huerto.* TO 'huerto'@'localhost';
