// rutas/salidas.mjs — el recurso «salidas»
import { Router } from 'express';
import { bd } from '../bd.mjs';
import { exigirToken } from '../middlewares/token.mjs';
import { ErrorDeApi } from '../middlewares/errores.mjs';

export const salidas = Router();

const DIFICULTADES = ['baja', 'media', 'alta'];
const POR_PAGINA = 5;
const COLUMNAS = 'id, nombre, fecha, dificultad, plazas, inscritos';

// Un identificador de la ruta es un entero positivo, o la salida no existe
function idDe(texto) {
  if (!/^[1-9][0-9]*$/.test(texto)) throw new ErrorDeApi(404, 'Esa salida no existe');
  return Number(texto);
}

// Una fecha del contrato: un texto AAAA-MM-DD que además exista en el calendario
function esFecha(texto) {
  if (typeof texto !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(texto)) return false;
  const fecha = new Date(texto);
  return !Number.isNaN(fecha.getTime()) && fecha.toISOString().slice(0, 10) === texto;
}

// Valida los datos de una salida que llegan en el cuerpo. Devuelve un objeto con el error de cada campo, vacío si todo va bien
function erroresDeSalida(datos) {
  const errores = {};
  if (typeof datos.nombre !== 'string' || datos.nombre.trim().length < 3 || datos.nombre.length > 80) {
    errores.nombre = 'Entre 3 y 80 letras';
  }
  if (!esFecha(datos.fecha)) {
    errores.fecha = 'Una fecha que exista, con la forma AAAA-MM-DD';
  }
  if (!DIFICULTADES.includes(datos.dificultad)) {
    errores.dificultad = 'Una de: ' + DIFICULTADES.join(', ');
  }
  if (!Number.isInteger(datos.plazas) || datos.plazas < 1 || datos.plazas > 60) {
    errores.plazas = 'Un número entero entre 1 y 60';
  }
  return errores;
}

// GET /api/salidas?dificultad=alta&buscar=oroel&pagina=2
salidas.get('/', async (req, res) => {
  const { dificultad, buscar, pagina = '1' } = req.query;
  if (dificultad !== undefined && !DIFICULTADES.includes(dificultad)) {
    throw new ErrorDeApi(400, 'dificultad tiene que ser una de: ' + DIFICULTADES.join(', '));
  }
  if (!/^[1-9][0-9]*$/.test(pagina)) {
    throw new ErrorDeApi(400, 'pagina tiene que ser un número entero desde 1');
  }
  if (buscar !== undefined && (typeof buscar !== 'string' || buscar.length > 40)) {
    throw new ErrorDeApi(400, 'buscar tiene que ser un texto de 40 letras como mucho');
  }
  const condiciones = [];
  const filtro = [];                                   // los datos de fuera viajan aparte, uno por cada marcador
  if (dificultad) { condiciones.push('dificultad = ?'); filtro.push(dificultad); }
  if (buscar) { condiciones.push('nombre LIKE ?'); filtro.push(`%${buscar}%`); }
  const donde = condiciones.length > 0 ? 'WHERE ' + condiciones.join(' AND ') : '';
  const [[{ total }]] = await bd.execute(`SELECT COUNT(*) AS total FROM salidas ${donde}`, filtro);
  const salto = (Number(pagina) - 1) * POR_PAGINA;
  const [datos] = await bd.execute(
    `SELECT ${COLUMNAS} FROM salidas ${donde} ORDER BY fecha LIMIT ? OFFSET ?`,
    [...filtro, POR_PAGINA, salto],
  );
  res.json({ total, pagina: Number(pagina), por_pagina: POR_PAGINA, datos });
});

// GET /api/salidas/3
salidas.get('/:id', async (req, res) => {
  const id = idDe(req.params.id);
  const [filas] = await bd.execute(`SELECT ${COLUMNAS} FROM salidas WHERE id = ?`, [id]);
  if (filas.length === 0) throw new ErrorDeApi(404, 'Esa salida no existe');
  res.json(filas[0]);
});

// POST /api/salidas
salidas.post('/', exigirToken, async (req, res) => {
  const datos = req.body ?? {};
  const errores = erroresDeSalida(datos);
  if (Object.keys(errores).length > 0) {
    return res.status(422).json({ error: 'Datos no válidos', campos: errores });
  }
  const [resultado] = await bd.execute(
    'INSERT INTO salidas (nombre, fecha, dificultad, plazas) VALUES (?, ?, ?, ?)',
    [datos.nombre.trim(), datos.fecha, datos.dificultad, datos.plazas],
  );
  const [filas] = await bd.execute(`SELECT ${COLUMNAS} FROM salidas WHERE id = ?`, [resultado.insertId]);
  res.status(201).location(`/api/salidas/${resultado.insertId}`).json(filas[0]);
});

// PATCH /api/salidas/3   con   { "plazas": 18 }
salidas.patch('/:id', exigirToken, async (req, res) => {
  const id = idDe(req.params.id);
  const plazas = req.body?.plazas;
  if (!Number.isInteger(plazas) || plazas < 1 || plazas > 60) {
    return res.status(422).json({ error: 'Datos no válidos', campos: { plazas: 'Un número entero entre 1 y 60' } });
  }
  const [filas] = await bd.execute('SELECT id FROM salidas WHERE id = ?', [id]);
  if (filas.length === 0) throw new ErrorDeApi(404, 'Esa salida no existe');
  await bd.execute('UPDATE salidas SET plazas = ? WHERE id = ?', [plazas, id]);   // si baja de los inscritos, MySQL da el 3819
  const [despues] = await bd.execute(`SELECT ${COLUMNAS} FROM salidas WHERE id = ?`, [id]);
  res.json(despues[0]);
});

// DELETE /api/salidas/3
salidas.delete('/:id', exigirToken, async (req, res) => {
  const id = idDe(req.params.id);
  const [resultado] = await bd.execute('DELETE FROM salidas WHERE id = ?', [id]);   // con inscripciones, MySQL da el 1451
  if (resultado.affectedRows === 0) throw new ErrorDeApi(404, 'Esa salida no existe');
  res.status(204).end();
});

// GET /api/salidas/3/inscripciones
salidas.get('/:id/inscripciones', async (req, res) => {
  const id = idDe(req.params.id);
  const [filas] = await bd.execute('SELECT id FROM salidas WHERE id = ?', [id]);
  if (filas.length === 0) throw new ErrorDeApi(404, 'Esa salida no existe');
  const [datos] = await bd.execute(
    `SELECT u.usuario, u.nombre, i.apuntado_el
     FROM inscripciones i JOIN usuarios u ON u.id = i.usuario_id
     WHERE i.salida_id = ? ORDER BY i.apuntado_el, u.usuario`,
    [id],
  );
  res.json({ total: datos.length, datos });
});

// POST /api/salidas/3/inscripciones   con   { "usuario": "lucia.ramos" }
// Dos escrituras que van juntas: ocupar la plaza y guardar la fila. O las dos, o ninguna.
salidas.post('/:id/inscripciones', exigirToken, async (req, res) => {
  const id = idDe(req.params.id);
  const usuario = req.body?.usuario;
  if (typeof usuario !== 'string' || usuario === '') {
    return res.status(422).json({ error: 'Datos no válidos', campos: { usuario: 'El nombre de la cuenta' } });
  }
  const [filas] = await bd.execute('SELECT id FROM salidas WHERE id = ?', [id]);
  if (filas.length === 0) throw new ErrorDeApi(404, 'Esa salida no existe');

  const conexion = await bd.getConnection();           // una conexión para las dos escrituras
  try {
    await conexion.beginTransaction();
    const [plaza] = await conexion.execute(
      'UPDATE salidas SET inscritos = inscritos + 1 WHERE id = ? AND inscritos < plazas', [id]);
    if (plaza.affectedRows === 0) throw new ErrorDeApi(409, 'La salida está completa');
    const [fila] = await conexion.execute(
      'INSERT INTO inscripciones (salida_id, usuario_id) SELECT ?, id FROM usuarios WHERE usuario = ?', [id, usuario]);
    if (fila.affectedRows === 0) throw new ErrorDeApi(422, 'No hay ninguna cuenta con ese nombre');
    await conexion.commit();
  } catch (error) {
    await conexion.rollback();
    if (error.errno === 1062) throw new ErrorDeApi(409, 'Esa persona ya está apuntada');
    throw error;
  } finally {
    conexion.release();                                // siempre vuelve al grupo
  }
  res.status(201).location(`/api/salidas/${id}/inscripciones/${usuario}`).json({ salida_id: id, usuario });
});

// DELETE /api/salidas/3/inscripciones/lucia.ramos
salidas.delete('/:id/inscripciones/:usuario', exigirToken, async (req, res) => {
  const id = idDe(req.params.id);
  const conexion = await bd.getConnection();
  try {
    await conexion.beginTransaction();
    const [fila] = await conexion.execute(
      `DELETE i FROM inscripciones i JOIN usuarios u ON u.id = i.usuario_id
       WHERE i.salida_id = ? AND u.usuario = ?`, [id, req.params.usuario]);
    if (fila.affectedRows === 0) throw new ErrorDeApi(404, 'Esa persona no está apuntada a esa salida');
    await conexion.execute('UPDATE salidas SET inscritos = inscritos - 1 WHERE id = ?', [id]);
    await conexion.commit();
  } catch (error) {
    await conexion.rollback();
    throw error;
  } finally {
    conexion.release();
  }
  res.status(204).end();
});
