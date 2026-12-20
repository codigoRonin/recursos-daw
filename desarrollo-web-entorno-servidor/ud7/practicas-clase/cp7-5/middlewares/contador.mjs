// middlewares/contador.mjs — cuenta las peticiones que han pasado por el servidor desde que arrancó
export const cuenta = { peticiones: 0, desde: new Date() };

export function contar(req, res, next) {
  cuenta.peticiones += 1;
  next();
}
