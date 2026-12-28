// comprobar-entorno.mjs — ¿está este equipo preparado para la UD8? Se ejecuta desde ud8/:
//     node comprobar-entorno.mjs
// Comprueba, en orden, lo que montas en el «Entorno de trabajo». Se para en lo primero que falta y dice qué hacer.
// No cambia nada: solo lee.
import { existsSync, readFileSync } from 'node:fs';

const MARCA = 'ESCRIBE-AQUI-UNA-CLAVE-INVENTADA';
const NOMBRES = ['PUERTO', 'CLUB_URL', 'TIEMPO_URL', 'TIEMPO_CLAVE', 'TIEMPO_ESPERA', 'TIEMPO_ATRIBUCION'];

const bien = (que) => console.log('  bien   ' + que);
function falta(que, arreglo) {
  console.log('  FALTA  ' + que + '\n\n' + arreglo);
  process.exit(1);
}
async function preguntar(direccion) {
  try {
    const respuesta = await fetch(direccion, { signal: AbortSignal.timeout(3000) });
    return { codigo: respuesta.status, cuerpo: await respuesta.json().catch(() => null) };
  } catch {
    return null;
  }
}

// 1. Node
if (typeof fetch !== 'function' || typeof process.loadEnvFile !== 'function') {
  falta('este Node es antiguo para la unidad', 'Instala la versión que la web de Node marca como LTS, como en el paso 1 de la UD7.');
}
bien('Node está al día');

// 2. La carpeta
if (!existsSync('package.json') || !existsSync('servicio-de-pruebas.mjs')) {
  falta('esta no es la carpeta de la unidad', 'Esta orden se escribe desde la carpeta ud8/. Entra en ella con: cd ud8');
}
bien('estás en la carpeta del proyecto');

// 3. Las dependencias
try {
  await import('express');
  await import('axios');
  await import('csv-parse/sync');
} catch {
  falta('no están instaladas las dependencias', 'Escribe npm install, desde ud8/.');
}
bien('las dependencias están instaladas (express, axios y csv-parse)');

// 4. El .env
if (!existsSync('.env')) {
  falta('no existe ud8/.env', 'Se crea copiando .env.ejemplo.');
}
if (readFileSync('.env', 'utf8').charCodeAt(0) === 0xfeff) {
  falta('el .env empieza con una marca invisible (BOM) y su primera línea no se lee',
    'Lo ha guardado el Bloc de notas. Ábrelo en VS Code, pulsa en «UTF-8 with BOM» abajo a la derecha, elige «Save with Encoding» y «UTF-8».');
}
process.loadEnvFile('.env');
const vacias = NOMBRES.filter((nombre) => !process.env[nombre] || process.env[nombre] === MARCA);
if (vacias.length > 0) {
  falta('al .env le falta rellenar: ' + vacias.join(', '), 'Ábrelo en VS Code y escribe lo que falta. La clave te la inventas tú.');
}
bien('.env existe y está relleno');

// 5. Lo que se da hecho
const DADOS = ['datos/municipios.csv', 'datos/ficha-municipios.json', 'datos/salidas-municipios.json', 'fuentes/pedir.mjs', 'fuentes/club.mjs', 'fuentes/lugares.mjs', 'ejemplos/consulta.mjs', 'publico/index.html'];
for (const fichero of DADOS) {
  if (!existsSync(fichero)) falta('no está ' + fichero, `Vuelve a copiar la carpeta ${fichero.split('/')[0]}/ del repositorio de recursos.`);
}
bien('están las cuatro carpetas que se dan hechas');

// 6. La API del club
const club = await preguntar(process.env.CLUB_URL + '/api/salidas');
if (club === null) {
  falta('la API del club no contesta en ' + process.env.CLUB_URL, 'Arráncala en otro terminal: la tuya, desde ud7/, o la de partida. Con cualquiera de las dos: npm start');
}
if (club.codigo !== 200 || typeof club.cuerpo?.total !== 'number') {
  falta(`en ${process.env.CLUB_URL} contesta algo que no es la API del club (código ${club.codigo})`, 'Mira qué programa tienes en ese puerto. Si es tu API y contesta 500, mira su terminal: suele ser MySQL parado.');
}
bien(`la API del club contesta: ${club.cuerpo.total} salidas`);
const nombres = club.cuerpo.datos.map((salida) => salida.nombre).join(' · ');
if (nombres.includes('\ufffd') || nombres.includes('Ã')) falta('las eñes y las tildes llegan rotas: ' + nombres, 'Carga otra vez crear-bd.sql, como en la UD6.');
bien('las eñes y las tildes llegan enteras: ' + (nombres.match(/[^·]*[ñáéíóú][^·]*/i)?.[0].trim() ?? 'no hay ninguna en esta página'));

// 7. El servicio de pruebas
const tiempo = await preguntar(process.env.TIEMPO_URL + '/_contador');
if (tiempo === null) {
  falta('el servicio de pruebas no contesta en ' + process.env.TIEMPO_URL, 'Arráncalo en otro terminal, desde ud8/: npm run tiempo');
}
if (typeof tiempo.cuerpo?.recibidas !== 'number') {
  falta(`en ${process.env.TIEMPO_URL} contesta algo que no es el servicio de pruebas`, 'Mira TIEMPO_URL en tu .env: tiene que ser http://127.0.0.1:3004');
}
bien('el servicio de pruebas contesta');

// 8. El puerto de tu aplicación
const propia = await preguntar(`http://127.0.0.1:${process.env.PUERTO}/`);
bien(propia === null ? `el puerto ${process.env.PUERTO} está libre` : `en el puerto ${process.env.PUERTO} ya contesta un programa: si es tu aplicación, bien; si no, ciérralo`);

console.log('\nEntorno preparado.');
