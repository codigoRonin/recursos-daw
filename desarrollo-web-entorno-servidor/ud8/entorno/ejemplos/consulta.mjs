// ejemplos/consulta.mjs — la consulta, escrita por programa
const params = new URLSearchParams({
  latitude: 42.57, longitude: 0.06, start_date: '2026-10-18', end_date: '2026-10-18',
  daily: 'temperature_2m_max,temperature_2m_min,precipitation_sum', timezone: 'Europe/Madrid',
});
console.log(`${process.env.TIEMPO_URL}/v1/archive?${params}`);

// Lo que pasa al pegar un valor a mano: el signo + de una dirección es un espacio
const base = `${process.env.TIEMPO_URL}/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18&daily=precipitation_sum`;
const zona = 'Etc/GMT+1';
const pegada = await fetch(`${base}&timezone=${zona}`);
const escrita = await fetch(`${base}&${new URLSearchParams({ timezone: zona })}`);
console.log('pegada a mano:', pegada.status, '· escrita por programa:', escrita.status);
