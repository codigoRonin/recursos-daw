// middlewares/token.mjs — deja pasar solo a quien trae el token en la cabecera Authorization
export function exigirToken(req, res, next) {
  const cabecera = req.get('Authorization') ?? '';
  if (!cabecera.startsWith('Bearer ')) {
    return res.status(401).set('WWW-Authenticate', 'Bearer').json({ error: 'Falta el token' });
  }
  if (cabecera.slice('Bearer '.length) !== process.env.API_TOKEN) {
    return res.status(403).json({ error: 'Ese token no vale' });
  }
  next();
}
