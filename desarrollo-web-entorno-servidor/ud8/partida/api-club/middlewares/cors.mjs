// middlewares/cors.mjs — deja que las páginas de los orígenes de la lista lean las respuestas de esta API
const PERMITIDOS = ['http://localhost:3000', 'http://127.0.0.1:3000'];

export function cors(req, res, next) {
  const origen = req.get('Origin');
  if (PERMITIDOS.includes(origen)) {
    res.set('Access-Control-Allow-Origin', origen);
    res.set('Access-Control-Allow-Methods', 'GET, POST, PATCH, DELETE');
    res.set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
  }
  if (req.method === 'OPTIONS') {
    return res.status(204).end();                     // la pregunta previa del navegador: se contesta sin cuerpo
  }
  next();
}
