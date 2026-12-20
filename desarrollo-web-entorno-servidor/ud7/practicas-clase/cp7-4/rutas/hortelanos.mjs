// rutas/hortelanos.mjs — el recurso «hortelanos»
import { Router } from 'express';
import { bd } from '../../bd.mjs';

export const hortelanos = Router();

// GET /api/hortelanos
hortelanos.get('/', async (req, res) => {
  const [datos] = await bd.execute('SELECT id, nombre, alta FROM hortelanos ORDER BY id');
  res.json({ total: datos.length, datos });
});

// POST /api/hortelanos   con   { "nombre": "Marta Cinca", "alta": "2027-02-06" }
hortelanos.post('/', async (req, res) => {
  const { nombre, alta } = req.body;
  const [resultado] = await bd.execute('INSERT INTO hortelanos (nombre, alta) VALUES (?, ?)', [nombre, alta]);
  res.json({ id: resultado.insertId, nombre, alta });
});
