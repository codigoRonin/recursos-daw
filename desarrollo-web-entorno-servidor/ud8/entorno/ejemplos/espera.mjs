// ejemplos/espera.mjs — con el servicio en modo lento (2 segundos): sin tiempo de espera y con él
const direccion = `${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18`;
async function cronometrar(rotulo, opciones) {
  const inicio = Date.now();
  let final;
  try {
    final = `código ${(await fetch(direccion, opciones)).status}`;
  } catch (error) {
    final = error.name;
  }
  console.log(`${rotulo}: ${final}, en torno a ${Math.round((Date.now() - inicio) / 500) / 2} s`);
}
await cronometrar('sin tiempo de espera', {});
await cronometrar('con AbortSignal.timeout(500)', { signal: AbortSignal.timeout(500) });
