// rutas/hortelanos.mjs — el recurso «hortelanos»
import { Router } from 'express';
import { bd } from '../../bd.mjs';

export const hortelanos = Router();

// Una fecha: un texto AAAA-MM-DD que además exista en el calendario
function esFecha(texto) {
  if (typeof texto !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(texto)) return false;
  const fecha = new Date(texto);
  return !Number.isNaN(fecha.getTime()) && fecha.toISOString().slice(0, 10) === texto;
}

// GET /api/hortelanos
hortelanos.get('/', async (req, res) => {
  const [datos] = await bd.execute('SELECT id, nombre, alta FROM hortelanos ORDER BY id');
  res.json({ total: datos.length, datos });
});

// POST /api/hortelanos   con   { "nombre": "Marta Cinca", "alta": "2027-02-06" }
hortelanos.post('/', async (req, res) => {
  const { nombre, alta } = req.body ?? {};
  const campos = {};
  if (typeof nombre !== 'string' || nombre.trim().length < 3 || nombre.length > 60) campos.nombre = 'Entre 3 y 60 letras';
  if (!esFecha(alta)) campos.alta = 'Una fecha que exista, con la forma AAAA-MM-DD';
  if (Object.keys(campos).length > 0) {
    return res.status(422).json({ error: 'Datos no válidos', campos });
  }
  const [resultado] = await bd.execute('INSERT INTO hortelanos (nombre, alta) VALUES (?, ?)', [nombre.trim(), alta]);   // si el nombre ya está, MySQL da el 1062
  res.status(201).location(`/api/hortelanos/${resultado.insertId}`).json({ id: resultado.insertId, nombre: nombre.trim(), alta });
});

// DELETE /api/hortelanos/7
hortelanos.delete('/:id', async (req, res) => {
  if (!/^[1-9][0-9]*$/.test(req.params.id)) return res.status(404).json({ error: 'Ese hortelano no existe' });
  const [resultado] = await bd.execute('DELETE FROM hortelanos WHERE id = ?', [Number(req.params.id)]);   // si lleva parcelas, MySQL da el 1451
  if (resultado.affectedRows === 0) return res.status(404).json({ error: 'Ese hortelano no existe' });
  res.status(204).end();
});
