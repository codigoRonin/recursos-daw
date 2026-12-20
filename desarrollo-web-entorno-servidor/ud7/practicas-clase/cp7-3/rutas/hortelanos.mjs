// rutas/hortelanos.mjs — el recurso «hortelanos»
import { Router } from 'express';
import { bd } from '../../bd.mjs';

export const hortelanos = Router();

// GET /api/hortelanos
hortelanos.get('/', async (req, res) => {
  const [datos] = await bd.execute('SELECT id, nombre, alta FROM hortelanos ORDER BY id');
  res.json({ total: datos.length, datos });
});
