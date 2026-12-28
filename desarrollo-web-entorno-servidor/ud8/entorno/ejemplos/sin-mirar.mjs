// ejemplos/sin-mirar.mjs — dar por buena la respuesta, y mirarla
const direccion = `${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18&daily=temperatura_maxima&timezone=Europe%2FMadrid`;
const respuesta = await fetch(direccion);
const cuerpo = await respuesta.json();
console.log('fetch no ha lanzado nada. ok:', respuesta.ok, '· código:', respuesta.status, '· motivo:', cuerpo.reason);
try {
  console.log(cuerpo.daily.temperature_2m_max[0]);
} catch (error) {
  console.log('Sin mirarlo:', error.name, '·', error.message);
}
