// fuentes/lluvia.mjs — cuánto ha llovido en el huerto entre dos días, los dos incluidos
import { readFileSync } from 'node:fs';
import { ErrorDeFuente, pedirJson } from '../../fuentes/pedir.mjs';

const huerto = JSON.parse(readFileSync('../huerto.json', 'utf8'));

export async function lluviaEntre(desde, hasta) {
  const consulta = new URLSearchParams({
    latitude: huerto.latitud, longitude: huerto.longitud, start_date: desde, end_date: hasta,
    daily: 'precipitation_sum', timezone: 'Europe/Madrid',
  });
  const cuerpo = await pedirJson(`${process.env.TIEMPO_URL}/v1/archive?${consulta}`, 'El servicio del tiempo');
  const lluvias = cuerpo?.daily?.precipitation_sum ?? [];
  if (cuerpo?.daily?.time?.[0] !== desde || lluvias.length === 0 || !lluvias.every(Number.isFinite)) {
    throw new ErrorDeFuente(502, 'El servicio del tiempo no trae la lluvia de esos días');
  }
  return Number(lluvias.reduce((suma, dia) => suma + dia, 0).toFixed(1));
}
