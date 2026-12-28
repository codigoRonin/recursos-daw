// ejemplos/varias-a-la-vez.mjs — tres peticiones a la vez a un servicio que solo contesta a dos
async function pedir(dia) {
  const respuesta = await fetch(`${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=${dia}&end_date=${dia}`);
  if (!respuesta.ok) throw new Error(`código ${respuesta.status}`);
  return dia;
}
const mando = () => fetch(`${process.env.TIEMPO_URL}/_mando?modo=429&deja=2`);
const dias = ['2026-10-18', '2026-10-25', '2026-11-08'];

await mando();
try {
  console.log('Promise.all:', await Promise.all(dias.map(pedir)));
} catch (error) {
  console.log('Promise.all: lanza «' + error.message + '» y no da ninguna');
}
await mando();
const resultados = await Promise.allSettled(dias.map(pedir));
console.log('Promise.allSettled:', resultados.map((resultado) => resultado.status).sort().join(' · '));
