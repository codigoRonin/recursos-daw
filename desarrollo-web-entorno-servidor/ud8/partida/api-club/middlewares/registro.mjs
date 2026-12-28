// middlewares/registro.mjs — escribe una línea por petición, cuando la respuesta ya ha salido
export function registro(req, res, next) {
  res.on('finish', () => console.log(`${req.method} ${req.originalUrl} → ${res.statusCode}`));
  next();
}
