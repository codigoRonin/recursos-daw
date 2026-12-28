// ejemplos/numeros.mjs — los números, escritos con coma decimal
import { readFileSync } from 'node:fs';
import { parse } from 'csv-parse/sync';

const filas = parse(new TextDecoder('windows-1252').decode(readFileSync('datos/municipios.csv')), { delimiter: ';', columns: true });
const aNumero = (texto) => Number(texto.replace(',', '.'));
const { NOMBRE_ACTUAL: nombre, LATITUD_ETRS89_REGCAN95: latitud } = filas.find((fila) => fila.COD_INE === '22107000000');
console.log(nombre, '· en el fichero:', latitud, '· Number():', Number(latitud), '· parseFloat():', parseFloat(latitud), '· aNumero():', aNumero(latitud));
const suma = (convertir) => filas.reduce((total, fila) => total + convertir(fila.SUPERFICIE), 0);
console.log('suma de superficies (ha) · Number():', suma(Number), '· parseFloat():', suma(parseFloat), '· aNumero():', suma(aNumero).toFixed(2));

// Avisos generales: nuestro fichero no trae ni puntos de millares ni códigos que empiecen por cero, pero otros sí
console.log("Number('1.234'):", Number('1.234'), "· Number('01001000000'):", Number('01001000000'));
