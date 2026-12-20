// rutas/zonas.mjs — un resumen por zona: cuántas parcelas, cuántos metros y cuántas están libres
import { Router } from 'express';
import { bd } from '../../bd.mjs';

export const zonas = Router();

// GET /api/zonas
zonas.get('/', async (req, res) => {
  const [filas] = await bd.execute(
    `SELECT zona, COUNT(*) AS parcelas, SUM(superficie) AS metros, SUM(estado = 'libre') AS libres
     FROM parcelas GROUP BY zona ORDER BY zona`);
  // COUNT llega como número; SUM llega como texto, porque MySQL lo devuelve como decimal
  const datos = filas.map((fila) => ({ ...fila, metros: Number(fila.metros), libres: Number(fila.libres) }));
  res.json({ total: datos.length, datos });
});
