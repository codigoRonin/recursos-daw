// pedido.mjs — cuántos sobres hay que comprar y cuánto cuestan. Desde la carpeta de la práctica: node pedido.mjs
import { readFileSync } from 'node:fs';
import { parse } from 'csv-parse/sync';

const texto = readFileSync('datos/catalogo.csv', 'utf8');
const catalogo = parse(texto, { delimiter: ';', columns: true });
const pedido = JSON.parse(readFileSync('datos/pedido.json', 'utf8'));
const aNumero = (escrito) => Number(escrito.replace(',', '.'));

let total = 0;
for (const { referencia, semillas } of pedido) {
  const sobre = catalogo.find((fila) => fila.referencia === referencia);
  const sobres = Math.ceil(semillas / aNumero(sobre.semillas_por_sobre));
  const importe = sobres * aNumero(sobre.precio);
  total += importe;
  console.log(`${referencia}  ${sobre.especie}, ${sobre.variedad}: ${sobres} sobres, ${importe.toFixed(2)} €`);
}
console.log(`Total: ${total.toFixed(2)} €`);
