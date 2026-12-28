// ejemplos/con-axios.mjs — la misma petición, buena y mala, con fetch y con axios
import axios from 'axios';

const cliente = axios.create({ baseURL: process.env.TIEMPO_URL, timeout: 1500 });
const params = { latitude: 42.57, longitude: 0.06, start_date: '2026-10-18', end_date: '2026-10-18', daily: 'precipitation_sum', timezone: 'Europe/Madrid' };

const buena = await cliente.get('/v1/archive', { params });
console.log('axios, bien:', buena.status, '· los datos ya convertidos, en data:', buena.data.daily.time[0]);

const mala = await fetch(`${process.env.TIEMPO_URL}/v1/archive?${new URLSearchParams({ ...params, daily: 'lluvia' })}`);
console.log('fetch, con un 400: no lanza. ok:', mala.ok);
try {
  await cliente.get('/v1/archive', { params: { ...params, daily: 'lluvia' } });
} catch (error) {
  console.log('axios, con un 400: lanza', error.name, '· error.response.status:', error.response.status, '· error.response.data.reason:', error.response.data.reason);
}
