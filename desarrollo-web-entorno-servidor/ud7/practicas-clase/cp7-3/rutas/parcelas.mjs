// rutas/parcelas.mjs — el recurso «parcelas»
import { Router } from 'express';
import { bd } from '../../bd.mjs';

export const parcelas = Router();

const RIEGOS = ['goteo', 'manta'];
const CON_HORTELANO = `SELECT p.ref, p.zona, p.superficie, p.riego, p.estado, h.nombre AS hortelano
                       FROM parcelas p LEFT JOIN adjudicaciones a ON a.parcela_ref = p.ref
                                       LEFT JOIN hortelanos h ON h.id = a.hortelano_id`;

// GET /api/parcelas?zona=Soto&riego=goteo
parcelas.get('/', async (req, res) => {
  const { zona, riego } = req.query;
  if (riego !== undefined && !RIEGOS.includes(riego)) {
    return res.status(400).json({ error: 'riego tiene que ser uno de: ' + RIEGOS.join(', ') });
  }
  if (zona !== undefined && (typeof zona !== 'string' || zona.length > 20)) {
    return res.status(400).json({ error: 'zona tiene que ser un texto de 20 letras como mucho' });
  }
  const condiciones = [];
  const filtro = [];                                   // los datos de fuera viajan aparte, uno por cada marcador
  if (zona) { condiciones.push('p.zona = ?'); filtro.push(zona); }
  if (riego) { condiciones.push('p.riego = ?'); filtro.push(riego); }
  const donde = condiciones.length > 0 ? 'WHERE ' + condiciones.join(' AND ') : '';
  const [datos] = await bd.execute(`${CON_HORTELANO} ${donde} ORDER BY p.ref`, filtro);
  res.json({ total: datos.length, datos });
});

// GET /api/parcelas/H03
parcelas.get('/:ref', async (req, res) => {
  const [filas] = await bd.execute(`${CON_HORTELANO} WHERE p.ref = ?`, [req.params.ref]);
  if (filas.length === 0) return res.status(404).json({ error: 'Esa parcela no existe' });
  res.json(filas[0]);
});
