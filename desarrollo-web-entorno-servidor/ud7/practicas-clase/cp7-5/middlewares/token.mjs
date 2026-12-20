// middlewares/token.mjs — leer es libre; para todo lo demás hace falta el token en la cabecera Authorization
export function tokenParaEscribir(req, res, next) {
  if (req.method === 'GET') return next();
  const cabecera = req.get('Authorization') ?? '';
  if (!cabecera.startsWith('Bearer ')) {
    return res.status(401).set('WWW-Authenticate', 'Bearer').json({ error: 'Falta el token' });
  }
  if (cabecera.slice('Bearer '.length) !== process.env.API_TOKEN) {
    return res.status(403).json({ error: 'Ese token no vale' });
  }
  next();
}
