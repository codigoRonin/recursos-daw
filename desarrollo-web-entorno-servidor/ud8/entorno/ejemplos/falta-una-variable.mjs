// ejemplos/falta-una-variable.mjs — un 200 al que le falta lo que ibas a usar
const pedir = async (variables) => {
  const params = new URLSearchParams({ latitude: 42.57, longitude: 0.06, start_date: '2026-10-18', end_date: '2026-10-18', daily: variables, timezone: 'Europe/Madrid' });
  const respuesta = await fetch(`${process.env.TIEMPO_URL}/v1/archive?${params}`);
  return { codigo: respuesta.status, daily: (await respuesta.json()).daily };
};
for (const variables of ['temperature_2m_max,precipitation_sum', 'precipitation_sum']) {
  const { codigo, daily } = await pedir(variables);
  const maxima = daily.temperature_2m_max?.[0];
  console.log(`${codigo} · sin mirar: «Máxima: ${maxima} °C» · ¿es del día pedido? ${daily.time[0] === '2026-10-18'} · ¿es un número? ${Number.isFinite(maxima)}`);
}
