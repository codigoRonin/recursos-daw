// servicio-de-pruebas.mjs — un doble del servicio del tiempo, en tu equipo. Se arranca desde ud8/ con: npm run tiempo
// Contesta con la misma forma que el archivo histórico de Open-Meteo, pero SUS CIFRAS SON INVENTADAS:
// salen de una cuenta fija, para que la misma pregunta tenga siempre la misma respuesta.
// No hace falta entenderlo para usarlo. Solo necesita lo que Node ya trae.
//
// Se le pregunta como al de verdad:    /v1/archive?latitude=…&longitude=…&start_date=…&end_date=…&daily=…&timezone=…
// Y tiene mandos, que el de verdad no tiene:
//   /_mando?modo=normal            contesta bien
//   /_mando?modo=lento&ms=3000     contesta bien, pero tarde
//   /_mando?modo=400               dice que la petición está mal
//   /_mando?modo=401               pide la clave: solo contesta a quien trae la de TIEMPO_CLAVE en apikey
//   /_mando?modo=429&deja=3        contesta a tres peticiones más y corta por cuota
//   /_mando?modo=500               falla por dentro
//   /_mando?modo=html              contesta una página en vez de datos
//   /_mando?modo=vacio             contesta 200 y ningún dato
//   /_mando?modo=nulos             contesta 200 con null donde irían las cifras
//   /_contador                     cuántas peticiones ha recibido; con ?cero=1, vuelve a contar desde cero
import { createServer } from 'node:http';

const puerto = Number(process.env.PUERTO_TIEMPO ?? 3004);
const clave = process.env.TIEMPO_CLAVE ?? '';
const MODOS = ['normal', 'lento', '400', '401', '429', '500', 'html', 'vacio', 'nulos'];
const estado = { modo: 'normal', ms: 3000, deja: 0, recibidas: 0, quedan: 600 };

// Una cifra fija entre 0 y 1 para cada lugar, día y asunto
function azar(...partes) {
  let semilla = 7;
  for (const letra of partes.join('|')) semilla = (semilla * 31 + letra.codePointAt(0)) % 1000003;
  return (semilla * 7919 % 1000) / 1000;
}
const redondear = (numero, decimales = 1) => Number(numero.toFixed(decimales));

// Las variables que sabe contestar, con su unidad y su cuenta
const VARIABLES = {
  temperature_2m_max: ['°C', (lat, lon, dia) => redondear(6 + azar(lat, lon, dia, 'max') * 14)],
  temperature_2m_min: ['°C', (lat, lon, dia) => redondear(6 + azar(lat, lon, dia, 'max') * 14 - 4 - azar(lat, lon, dia, 'min') * 8)],
  precipitation_sum: ['mm', (lat, lon, dia) => (azar(lat, lon, dia, 'llueve') < 0.4 ? redondear(azar(lat, lon, dia, 'mm') * 20) : 0)],
  wind_speed_10m_max: ['km/h', (lat, lon, dia) => redondear(5 + azar(lat, lon, dia, 'viento') * 40)],
  daylight_duration: ['s', (lat, lon, dia) => {
    const numeroDeDia = (Date.parse(dia) - Date.parse(dia.slice(0, 4) + '-01-01')) / 86400000;
    const declinacion = -0.4093 * Math.cos((2 * Math.PI * (numeroDeDia + 10)) / 365);
    const coseno = -Math.tan((lat * Math.PI) / 180) * Math.tan(declinacion);
    return redondear((Math.acos(Math.min(1, Math.max(-1, coseno))) / Math.PI) * 86400, 2);
  }],
};

const esFecha = (texto) => /^\d{4}-\d{2}-\d{2}$/.test(texto ?? '') && !Number.isNaN(Date.parse(texto)) && new Date(texto).toISOString().startsWith(texto);

function diasEntre(desde, hasta) {
  const dias = [];
  for (let t = Date.parse(desde); t <= Date.parse(hasta); t += 86400000) dias.push(new Date(t).toISOString().slice(0, 10));
  return dias;
}

// Segundos de diferencia con la hora universal en esa zona, en invierno. Devuelve null si la zona no existe.
// El de verdad usa el desfase del momento en que preguntas, no el del día pedido: en diciembre dijo 3600 para un día de octubre
function desfase(zona) {
  try {
    const partes = new Intl.DateTimeFormat('en-US', { timeZone: zona, timeZoneName: 'longOffset' }).formatToParts(new Date('2027-01-15T12:00:00Z'));
    const [, signo, horas, minutos] = partes.find((p) => p.type === 'timeZoneName').value.match(/GMT(?:([+-])(\d{2}):(\d{2}))?/);
    return signo ? (signo === '-' ? -1 : 1) * (Number(horas) * 3600 + Number(minutos) * 60) : 0;
  } catch {
    return null;
  }
}

function contestar(res, codigo, cuerpo, cabeceras = {}) {
  res.writeHead(codigo, { 'Content-Type': 'application/json; charset=utf-8', ...cabeceras });
  res.end(JSON.stringify(cuerpo));
}
const rechazar = (res, codigo, motivo, cabeceras) => contestar(res, codigo, { error: true, reason: motivo }, cabeceras);

function atenderMando(res, consulta) {
  const modo = consulta.get('modo');
  if (!MODOS.includes(modo)) return contestar(res, 400, { error: 'modo tiene que ser uno de: ' + MODOS.join(', ') });
  estado.modo = modo;
  estado.ms = Number(consulta.get('ms') ?? 3000);
  estado.deja = Number(consulta.get('deja') ?? 0);
  contestar(res, 200, { modo });
}

async function atenderTiempo(res, consulta, origen) {
  estado.recibidas += 1;
  estado.quedan = Math.max(0, estado.quedan - 1);
  // Como el de verdad: dice cuánta cuota queda, y deja que lo lean las páginas de otros orígenes
  res.setHeader('X-RateLimit-Limit', '600.0');
  res.setHeader('X-RateLimit-Remaining', `${estado.modo === '429' ? Math.max(0, estado.deja - 1) : estado.quedan}.0`);
  if (origen) res.setHeader('Access-Control-Allow-Origin', '*');
  const { modo } = estado;
  if (modo === 'lento') await new Promise((seguir) => setTimeout(seguir, estado.ms));
  if (modo === 'html') {
    res.writeHead(502, { 'Content-Type': 'text/html; charset=utf-8' });
    return res.end('<html><body><h1>502 Bad Gateway</h1></body></html>\n');
  }
  if (modo === 'vacio') return contestar(res, 200, {});
  if (modo === '400') return rechazar(res, 400, 'Fallo provocado con el mando: petición incorrecta');
  if (modo === '500') return rechazar(res, 500, 'Fallo provocado con el mando: error interno');
  if (modo === '401' && (clave === '' || consulta.get('apikey') !== clave)) return rechazar(res, 401, 'Falta la clave o no vale');
  // El 401, el 429 y el 500 son nuestros y no se comparan: no se provocan contra el servicio real
  if (modo === '429') {
    if (estado.deja <= 0) return rechazar(res, 429, 'Demasiadas peticiones: espera un minuto', { 'Retry-After': '60' });
    estado.deja -= 1;
  }

  // Lo que mira de la petición, en este orden. Los textos están en español a propósito: los del servicio de verdad son otros
  const latitud = Number(consulta.get('latitude') || NaN);
  const longitud = Number(consulta.get('longitude') || NaN);
  const desde = consulta.get('start_date');
  const hasta = consulta.get('end_date');
  const zona = consulta.get('timezone');
  const pedidas = (consulta.get('daily') ?? '').split(',').filter((nombre) => nombre !== '');
  if (Number.isNaN(latitud) || Number.isNaN(longitud)) return rechazar(res, 400, 'latitude y longitude tienen que ser números');
  if (Math.abs(latitud) > 90 || Math.abs(longitud) > 180) return rechazar(res, 400, 'Esas coordenadas no existen');
  if (!esFecha(desde) || !esFecha(hasta)) return rechazar(res, 400, 'start_date y end_date tienen que ser fechas AAAA-MM-DD');
  if (hasta < desde) return rechazar(res, 400, 'end_date es anterior a start_date');
  if (diasEntre(desde, hasta).length > 366) return rechazar(res, 400, 'Este doble contesta un año como mucho');
  const desconocida = pedidas.find((nombre) => !Object.hasOwn(VARIABLES, nombre));
  if (desconocida) return rechazar(res, 400, `No existe la variable ${desconocida}`);
  if (hasta > new Date().toISOString().slice(0, 10)) return rechazar(res, 400, 'Ese día todavía no ha pasado');
  const segundos = desfase(zona ?? 'GMT');
  if (segundos === null) return rechazar(res, 400, 'Esa zona horaria no existe');

  const dias = diasEntre(desde, hasta);
  const celda = (grados) => redondear(Math.round(grados * 10) / 10, 1);      // contesta con el centro de su cuadrícula, no con tu punto
  const cuerpo = {
    latitude: celda(latitud), longitude: celda(longitud), generationtime_ms: 0.1,
    utc_offset_seconds: segundos, timezone: zona ?? 'GMT', timezone_abbreviation: segundos === 0 ? 'GMT' : `GMT${segundos > 0 ? '+' : ''}${segundos / 3600}`,
    elevation: Math.round(300 + azar(latitud, longitud, 'altura') * 1500),
  };
  if (pedidas.length > 0) {
    cuerpo.daily_units = { time: 'iso8601' };
    cuerpo.daily = { time: dias };
    for (const nombre of pedidas) {
      const [unidad, cuenta] = VARIABLES[nombre];
      cuerpo.daily_units[nombre] = unidad;
      cuerpo.daily[nombre] = dias.map((dia) => (modo === 'nulos' ? null : cuenta(latitud, longitud, dia)));
    }
  }
  contestar(res, 200, cuerpo);
}

const servidor = createServer(async (req, res) => {
  const url = new URL(req.url, 'http://127.0.0.1');
  if (url.pathname === '/_mando') return atenderMando(res, url.searchParams);
  if (url.pathname === '/_contador') {
    if (url.searchParams.get('cero') === '1') Object.assign(estado, { recibidas: 0, quedan: 600 });
    return contestar(res, 200, { recibidas: estado.recibidas });
  }
  if (url.pathname === '/v1/archive') return atenderTiempo(res, url.searchParams, req.headers.origin);
  rechazar(res, 404, 'Esa ruta no existe');
});

servidor.on('error', (error) => {
  console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
  process.exit(1);
});
servidor.listen(puerto, '127.0.0.1', () => console.log(`Servicio de pruebas en http://127.0.0.1:${puerto} (cifras inventadas)`));
