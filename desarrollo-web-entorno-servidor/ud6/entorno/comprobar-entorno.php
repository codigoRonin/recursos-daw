<?php
declare(strict_types=1);
// comprobar-entorno.php — ¿está este equipo preparado para la UD6? Se ejecuta desde la raíz del repositorio:
//     php ud6/comprobar-entorno.php
// Comprueba, en orden, lo que montas en el «Entorno de trabajo». Se para en lo primero que falta y dice a qué paso volver.
// No cambia nada: solo lee. Usa PDO, que es la materia del apartado 3: vuelve a leerlo cuando lo termines.

const DSN     = 'mysql:host=127.0.0.1;port=3306;dbname=club;charset=utf8mb4';
const USUARIO = 'club';
const MARCA   = 'ESCRIBE-AQUI-TU-CONTRASEÑA';

function bien(string $que): void
{
    echo '  bien   ', $que, "\n";
}

function falta(string $que, string $arreglo): never
{
    echo '  FALTA  ', $que, "\n\n", $arreglo, "\n";
    exit(1);
}

// 1. El controlador
$ini = php_ini_loaded_file() ?: '(ninguno)';
if (!extension_loaded('pdo_mysql')) {
    falta('PHP no tiene el controlador de MySQL (pdo_mysql)',
        "Vuelve al paso 3. El php.ini que carga este PHP es: $ini");
}
bien('PHP tiene el controlador de MySQL (pdo_mysql)');

// 2. El fichero local, con la contraseña
$fichero = __DIR__ . '/config/config.local.php';
if (!is_file($fichero)) {
    falta('no existe ud6/config/config.local.php', 'Vuelve al paso 7: se crea copiando config.local.ejemplo.php.');
}
$local = require $fichero;
$clave = $local['bd_clave'] ?? '';
if ($clave === '' || $clave === MARCA) {
    falta('config.local.php no tiene todavía tu contraseña', 'Vuelve al paso 7: en bd_clave va la contraseña del usuario club.');
}
bien('config.local.php existe y tiene una contraseña');

// 3. La conexión. Si tu servidor no está donde dice DSN, tu config.local.php puede decir otra cosa en bd_dsn
try {
    $pdo = new PDO($local['bd_dsn'] ?? DSN, $local['bd_usuario'] ?? USUARIO, $clave, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    $numero  = $e->errorInfo[1] ?? 0;                        // el número que MySQL da entre corchetes
    $arreglo = match ($numero) {
        2002    => 'Nadie contesta en ese puerto: el servidor de MySQL está parado. Vuelve al paso 2.',
        1045    => 'El servidor contesta, pero no acepta ese usuario con esa contraseña. Tiene que ser la misma en crear-usuario.sql y en config.local.php: pasos 6 y 7.',
        1044,
        1049    => 'El usuario entra, pero no llega a la base de datos club. Carga crear-bd.sql (paso 5) y crear-usuario.sql (paso 6).',
        default => 'Copia el mensaje entero y busca su número en el apartado 11.',
    };
    falta('PHP no ha podido entrar en MySQL: ' . $e->getMessage(), $arreglo);
}
bien('PHP entra en MySQL');

// 4. Quién ha entrado, en qué servidor y con qué permisos
$quien = $pdo->query('SELECT CURRENT_USER()')->fetchColumn();
if (str_starts_with($quien, 'root@')) {
    falta("la aplicación está entrando como $quien", 'La aplicación nunca entra como root. Vuelve a los pasos 6 y 7.');
}
bien("como $quien");

$version = implode('.', array_slice(explode('.', $pdo->query('SELECT VERSION()')->fetchColumn()), 0, 2));
if ($version === '8.4') {
    bien('el servidor es MySQL 8.4');
} else {
    echo "  aviso  el servidor es MySQL $version, y la unidad está preparada con la serie 8.4\n";
}

$permisos = $pdo->query('SHOW GRANTS')->fetchAll(PDO::FETCH_COLUMN);
$justos   = ['GRANT USAGE ON *.* TO `club`@`localhost`', 'GRANT SELECT, INSERT, UPDATE, DELETE ON `club`.* TO `club`@`localhost`'];
if ($permisos !== $justos) {
    falta("los permisos de $quien no son los de crear-usuario.ejemplo.sql:\n         " . implode("\n         ", $permisos),
        'Vuelve al paso 6 y compara tu crear-usuario.sql con el fichero de ejemplo.');
}
bien('con los permisos justos: leer y escribir filas en club, y nada más');

// 5. Los datos
$usuarios = $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$salidas  = $pdo->query('SELECT COUNT(*) FROM salidas')->fetchColumn();
if ((int) $usuarios !== 8 || (int) $salidas !== 12) {
    echo "  aviso  hay $usuarios usuarios y $salidas salidas. Recién cargada, la base de datos tiene 8 y 12.\n";
    echo "         Si no los has cambiado tú, vuelve a cargar crear-bd.sql (paso 5).\n";
} else {
    bien('8 usuarios y 12 salidas');
}

$fila = $pdo->query('SELECT nombre, CHAR_LENGTH(nombre) AS letras FROM salidas WHERE id = 3')->fetch(PDO::FETCH_ASSOC);
if ($fila === false || $fila['nombre'] !== 'Cañón de Añisclo' || (int) $fila['letras'] !== 16) {
    echo '  aviso  la salida 3 no es «Cañón de Añisclo» con sus 16 letras: ', $fila === false ? 'no existe' : $fila['nombre'], "\n";
    echo "         Si ves letras raras, vuelve a cargar crear-bd.sql (paso 5) y mira que su primera orden sea SET NAMES utf8mb4.\n";
} else {
    bien('las eñes y las tildes han llegado enteras: ' . $fila['nombre']);
}

echo "\nEntorno preparado.\n";
