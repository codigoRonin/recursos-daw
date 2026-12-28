// ejemplos/marca-invisible.mjs — lo que pasa si alguien vuelve a guardar el fichero como «CSV UTF-8» con una hoja de cálculo
import { readFileSync } from 'node:fs';
import { parse } from 'csv-parse/sync';

const guardado = '\ufeff' + new TextDecoder('windows-1252').decode(readFileSync('datos/municipios.csv'));
for (const bom of [false, true]) {
  const [fila] = parse(guardado, { delimiter: ';', columns: true, bom });
  const primera = Object.keys(fila)[0];
  console.log(`bom: ${bom} · primera columna: ${primera.replace('\ufeff', '<marca>')} · letras: ${primera.length} · fila.COD_INE: ${fila.COD_INE}`);
}
