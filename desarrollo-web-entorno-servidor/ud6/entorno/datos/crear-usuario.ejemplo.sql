-- datos/crear-usuario.ejemplo.sql — el usuario con el que entra la aplicación del club
-- 1. Copia este fichero como crear-usuario.sql (esa copia no se sube: está en .gitignore).
-- 2. En la copia, cambia ESCRIBE-AQUI-TU-CONTRASEÑA por una contraseña tuya. La misma va en config/config.local.php.
-- 3. Ejecútala una vez, como root, después de crear-bd.sql.
-- El usuario puede leer y escribir filas de la base de datos club. No puede crear ni borrar tablas, ni ver otras bases de datos.

CREATE USER IF NOT EXISTS 'club'@'localhost' IDENTIFIED BY 'ESCRIBE-AQUI-TU-CONTRASEÑA';
GRANT SELECT, INSERT, UPDATE, DELETE ON club.* TO 'club'@'localhost';
