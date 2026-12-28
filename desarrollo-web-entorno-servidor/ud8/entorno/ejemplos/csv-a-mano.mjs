// ejemplos/csv-a-mano.mjs — partir el fichero a mano, y con la librería
import { readFileSync } from 'node:fs';
import { parse } from 'csv-parse/sync';

const texto = new TextDecoder('windows-1252').decode(readFileSync('datos/municipios.csv'));
const lineas = texto.trimEnd().split('\n').map((linea) => linea.split(';'));
console.log('a mano · filas:', lineas.length - 1, '· columnas de cada una:', [...new Set(lineas.map((linea) => linea.length))].join(' y '));
console.log('a mano · la última columna se llama', JSON.stringify(lineas[0].at(-1)));

const filas = parse(texto, { delimiter: ';', columns: true });
console.log('con csv-parse · filas:', filas.length, '· la última columna se llama', JSON.stringify(Object.keys(filas[0]).at(-1)));
console.log(filas.find((fila) => fila.COD_INE === '22107000000'));
