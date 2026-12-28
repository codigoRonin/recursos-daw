// ejemplos/no-es-json.mjs — con el servicio en modo html
const respuesta = await fetch(`${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18`);
console.log(respuesta.status, respuesta.headers.get('content-type'));
try {
  await respuesta.json();
} catch (error) {
  console.log(error.name, '·', error.message);
}
