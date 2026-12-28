// ejemplos/llave.mjs — casar las salidas con su municipio: por el nombre y por el código
import { readFileSync } from 'node:fs';
import { parse } from 'csv-parse/sync';

const filas = parse(new TextDecoder('windows-1252').decode(readFileSync('datos/municipios.csv')), { delimiter: ';', columns: true });
const nombres = JSON.parse(readFileSync('ejemplos/salidas-por-nombre.json', 'utf8'));          // como lo escribiría una persona
const codigos = JSON.parse(readFileSync('datos/salidas-municipios.json', 'utf8'));
const perdidos = nombres.filter((nombre) => !filas.some((fila) => fila.NOMBRE_ACTUAL === nombre));
console.log(`por el nombre: ${nombres.length - perdidos.length} de ${nombres.length} · se pierden: ${perdidos.join(' · ') || 'ninguno'}`);
const casados = Object.values(codigos).filter((codigo) => filas.some((fila) => fila.COD_INE === codigo));
console.log(`por el código: ${casados.length} de ${Object.keys(codigos).length}`);
