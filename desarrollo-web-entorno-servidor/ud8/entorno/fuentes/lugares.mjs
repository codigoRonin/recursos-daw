// fuentes/lugares.mjs — el repositorio propio: de dónde parte cada salida
import { readFileSync } from 'node:fs';

const leer = (fichero) => JSON.parse(readFileSync(fichero, 'utf8'));

const municipioDe = leer('datos/salidas-municipios.json');                     // { "1": "código del municipio", … }: lo sabe el club
const lugares = new Map(leer('datos/lugares.json').map((lugar) => [lugar.codigo, lugar]));

export const atribucionLugares = leer('datos/ficha-municipios.json').atribucion;

// Devuelve el lugar de una salida, o null si no se sabe
export function lugarDe(salidaId) {
  return lugares.get(municipioDe[salidaId]) ?? null;
}
