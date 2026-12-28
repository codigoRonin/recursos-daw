// ejemplos/codificacion.mjs — los mismos bytes, leídos de dos maneras
import { readFileSync } from 'node:fs';

const bytes = readFileSync('datos/municipios.csv');
for (const codificacion of ['utf-8', 'windows-1252']) {
  const texto = new TextDecoder(codificacion).decode(bytes);
  const linea = texto.split('\r\n').find((una) => una.startsWith('22024000000'));
  console.log(codificacion.padEnd(12), '·', linea.split(';')[2], '· letras rotas en todo el fichero:', texto.split('\ufffd').length - 1);
}
