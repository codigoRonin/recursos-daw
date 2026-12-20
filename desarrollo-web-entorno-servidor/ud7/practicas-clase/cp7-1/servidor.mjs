// servidor.mjs — la primera API que alguien le hizo a la asociación. Funciona, y su contrato está mal pensado.
// Se arranca con: node servidor.mjs   (no usa la base de datos ni el .env: los datos están escritos aquí)
// No hace falta que entiendas todavía este código: es del apartado 3. En esta práctica solo se le hacen peticiones.
import express from 'express';

const PARCELAS = [
  { ref: 'H01', zona: 'Ribera', superficie: 60, estado: 'adjudicada' },
  { ref: 'H02', zona: 'Ribera', superficie: 45, estado: 'libre' },
  { ref: 'H05', zona: 'Soto', superficie: 40, estado: 'libre' },
];
const app = express();
app.use(express.json());

app.get('/listarParcelas', (req, res) => res.json(PARCELAS));

app.get('/parcela', (req, res) => {
  const parcela = PARCELAS.find((p) => p.ref === req.query.ref);
  res.json(parcela ?? { error: 'No existe esa parcela' });
});

app.get('/borrarParcela', (req, res) => {
  const lugar = PARCELAS.findIndex((p) => p.ref === req.query.ref);
  if (lugar === -1) return res.json({ ok: false });
  PARCELAS.splice(lugar, 1);
  res.json({ ok: true });
});

app.post('/nuevaParcela', (req, res) => {
  if (!req.body?.ref) return res.json({ ok: false, motivo: 'Falta la referencia' });
  PARCELAS.push(req.body);
  res.json({ ok: true });
});

app.listen(3002, '127.0.0.1', () => console.log('API antigua de los huertos en http://127.0.0.1:3002'));
