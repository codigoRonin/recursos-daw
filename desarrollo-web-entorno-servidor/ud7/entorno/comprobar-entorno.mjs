// comprobar-entorno.mjs — ¿está este equipo preparado para la UD7? Se ejecuta desde ud7/:
//     node comprobar-entorno.mjs
// Comprueba, en orden, lo que montas en el «Entorno de trabajo». Se para en lo primero que falta y dice a qué paso volver.
// No cambia nada: solo lee. Usa lo que aprendes en los apartados 3 y 4: vuelve a leerlo cuando los termines.
import { existsSync, readFileSync } from 'node:fs';

const MARCAS = ['ESCRIBE-AQUI-TU-CONTRASEÑA', 'ESCRIBE-AQUI-UN-TOKEN-INVENTADO'];
const CLAVES = ['PUERTO', 'BD_HOST', 'BD_PUERTO', 'BD_NOMBRE', 'BD_USUARIO', 'BD_CLAVE', 'API_TOKEN'];

const bien = (que) => console.log('  bien   ' + que);
function falta(que, arreglo) {
  console.log('  FALTA  ' + que + '\n\n' + arreglo);
  process.exit(1);
}

// 1. Node
if (typeof fetch !== 'function' || typeof process.loadEnvFile !== 'function') {
  falta(`este Node (${process.version}) es antiguo para la unidad`, 'Vuelve al paso 1: instala la versión que la web de Node marca como LTS.');
}
bien('Node está al día');

// 2. La carpeta
if (!existsSync('package.json')) {
  falta('aquí no hay package.json', 'Esta orden se escribe desde la carpeta ud7/. Entra en ella con: cd ud7');
}
bien('estás en la carpeta del proyecto');

// 3. Las dependencias
let mysql;
try {
  await import('express');
  mysql = (await import('mysql2/promise')).default;
} catch {
  falta('no están instaladas las dependencias', 'Vuelve al paso 3: npm install, desde ud7/.');
}
bien('las dependencias están instaladas (express y mysql2)');

// 4. El .env
if (!existsSync('.env')) {
  falta('no existe ud7/.env', 'Vuelve al paso 4: se crea copiando .env.ejemplo.');
}
if (readFileSync('.env', 'utf8').charCodeAt(0) === 0xfeff) {
  falta('el .env empieza con una marca invisible (BOM) y su primera línea no se lee',
    'Lo ha guardado el Bloc de notas. Ábrelo en VS Code, pulsa en «UTF-8 with BOM» abajo a la derecha, elige «Save with Encoding» y «UTF-8».');
}
process.loadEnvFile('.env');
const vacias = CLAVES.filter((clave) => !process.env[clave] || MARCAS.includes(process.env[clave]));
if (vacias.length > 0) {
  falta('al .env le falta rellenar: ' + vacias.join(', '), 'Vuelve al paso 4.');
}
bien('.env existe y está relleno');

// 5. La conexión
let conexion;
try {
  conexion = await mysql.createConnection({
    host: process.env.BD_HOST, port: Number(process.env.BD_PUERTO), database: process.env.BD_NOMBRE,
    user: process.env.BD_USUARIO, password: process.env.BD_CLAVE, allowPublicKeyRetrieval: true,
  });
} catch (error) {
  const arreglos = {
    ECONNREFUSED: 'Nadie contesta en ese puerto: el servidor de MySQL está parado. Es el paso 2 del entorno de la UD6.',
    ER_ACCESS_DENIED_ERROR: 'El servidor contesta, pero no acepta ese usuario con esa contraseña. BD_CLAVE tiene que ser la del usuario club, la de tu ud6/config/config.local.php.',
    ER_DBACCESS_DENIED_ERROR: 'El usuario entra, pero no llega a esa base de datos. Mira BD_NOMBRE y BD_USUARIO en el .env.',
    ER_BAD_DB_ERROR: 'Esa base de datos no existe. Carga ud6/datos/crear-bd.sql como root: paso 5 del entorno de la UD6.',
  };
  falta('Node no ha podido entrar en MySQL: ' + (error.code ?? '') + ' ' + error.message,
    arreglos[error.code] ?? 'Copia el mensaje entero y búscalo en el apartado 10.');
}
bien('Node entra en MySQL');

// 6. Quién ha entrado y qué hay
const [[quien]] = await conexion.query('SELECT CURRENT_USER() AS usuario');
if (quien.usuario.startsWith('root@')) {
  await conexion.end();
  falta('la API está entrando como root', 'En BD_USUARIO va el usuario de la aplicación, no el administrador.');
}
bien('como ' + quien.usuario);
const [[cuenta]] = await conexion.query('SELECT (SELECT COUNT(*) FROM usuarios) AS usuarios, (SELECT COUNT(*) FROM salidas) AS salidas');
bien(`${cuenta.usuarios} usuarios y ${cuenta.salidas} salidas`);
const [[tercera]] = await conexion.query('SELECT nombre FROM salidas WHERE id = 3');
bien('las eñes y las tildes han llegado enteras: ' + tercera.nombre);
await conexion.end();

// 7. El puerto
try {
  const respuesta = await fetch(`http://127.0.0.1:${process.env.PUERTO}/`, { signal: AbortSignal.timeout(1500) });
  bien(`en el puerto ${process.env.PUERTO} ya contesta un programa (código ${respuesta.status}): si es tu API, bien; si no, cambia PUERTO`);
} catch {
  bien(`el puerto ${process.env.PUERTO} está libre`);
}

console.log('\nEntorno preparado.');
