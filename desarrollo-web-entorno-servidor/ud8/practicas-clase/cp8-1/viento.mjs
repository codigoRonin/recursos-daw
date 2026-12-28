// viento.mjs — qué días sopló tanto que hubo que recoger la malla del huerto. Desde la carpeta de la práctica:
//     node --env-file=../.env viento.mjs 2026-11-02 2026-11-15
import { readFileSync } from 'node:fs';

const TOPE = 35;                                       // con más de 35 km/h, la malla se recoge
const [desde, hasta] = process.argv.slice(2);
const huerto = JSON.parse(readFileSync('../huerto.json', 'utf8'));

const consulta = new URLSearchParams({
  latitude: huerto.latitud, longitude: huerto.longitud, start_date: desde, end_date: hasta,
  daily: 'wind_speed_max', timezone: 'Europe/Madrid',
});
const respuesta = await fetch(`${process.env.TIEMPO_URL}/v1/archive?${consulta}`);
const cuerpo = await respuesta.json();

const dias = cuerpo.daily?.time ?? [];
const fuertes = dias.filter((dia, i) => cuerpo.daily.wind_speed_max[i] > TOPE);
console.log(`Del ${desde} al ${hasta}: ${fuertes.length} días de recoger la malla`);
for (const dia of fuertes) console.log('  ' + dia);
