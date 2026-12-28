// servidor.mjs — ¿se riega o no se riega? Desde la carpeta de la práctica:
//     node --env-file=../.env --watch servidor.mjs
import { readFileSync } from 'node:fs';
import express from 'express';
import { ErrorDeFuente, pedirJson } from '../fuentes/pedir.mjs';
import { lluviaEntre } from './fuentes/lluvia.mjs';

const BASTA = { goteo: 10, manta: 20 };                // milímetros con los que una parcela aguanta sin riego
const ultimoRiego = JSON.parse(readFileSync('datos/ultimo-riego.json', 'utf8'));
const app = express();

// GET /api/riego?dia=2026-11-18
app.get('/api/riego', async (req, res) => {
  const { dia } = req.query;
  const { datos: parcelas } = await pedirJson(`${process.env.HUERTOS_URL}/api/parcelas`, 'La API de los huertos');
  const lluvias = await Promise.all(parcelas.map((parcela) => lluviaEntre(ultimoRiego[parcela.ref], dia)));
  const datos = parcelas.map((parcela, i) => ({
    ref: parcela.ref, riego: parcela.riego, desde: ultimoRiego[parcela.ref], lluvia_mm: lluvias[i],
    regar: lluvias[i] < BASTA[parcela.riego],
  }));
  res.json({ dia, total: datos.length, datos });
});

app.use((error, req, res, next) => {
  if (error instanceof ErrorDeFuente) return res.status(error.estado).json({ error: error.message });
  console.error('ERROR', error.name, error.message);
  res.status(500).json({ error: 'Error interno' });
});

const puerto = Number(process.env.PUERTO ?? 3005);
app.listen(puerto, '127.0.0.1', (error) => {
  if (error) {
    console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
    process.exit(1);
  }
  console.log(`¿Riego o no riego?, en http://127.0.0.1:${puerto}`);
});
