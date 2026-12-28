// ejemplos/cuota.mjs — cinco peticiones seguidas a un servicio que solo deja tres
for (let i = 1; i <= 5; i += 1) {
  const respuesta = await fetch(`${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18`);
  const quedan = Number(respuesta.headers.get('x-ratelimit-remaining'));
  const espera = respuesta.headers.get('retry-after');
  console.log(`petición ${i}: ${respuesta.status} · quedan ${quedan}${espera ? ` · espera ${espera} segundos` : ''}`);
}
