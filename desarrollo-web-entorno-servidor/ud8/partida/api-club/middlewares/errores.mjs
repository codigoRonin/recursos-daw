// middlewares/errores.mjs — lo que no ha contestado ninguna ruta, y lo que ha fallado en cualquiera

// Un error con su código de estado: lo lanza una ruta y lo contesta manejarErrores
export class ErrorDeApi extends Error {
  constructor(estado, mensaje) {
    super(mensaje);
    this.estado = estado;
  }
}

export function noEncontrada(req, res) {
  res.status(404).json({ error: 'Esa ruta no existe' });
}

// Los números de MySQL que esta API sabe traducir
const DE_MYSQL = {
  1062: [409, 'Ya existe'],
  1451: [409, 'No se puede borrar: hay datos que dependen de este'],
  3819: [409, 'Ese cambio rompe una regla de los datos'],
};

// Cuatro parámetros: así sabe Express que este middleware es el de los errores
export function manejarErrores(error, req, res, next) {
  if (error instanceof ErrorDeApi) {
    return res.status(error.estado).json({ error: error.message });
  }
  if (error.type === 'entity.parse.failed') {
    return res.status(400).json({ error: 'El cuerpo no es JSON válido' });
  }
  if (DE_MYSQL[error.errno]) {
    const [estado, mensaje] = DE_MYSQL[error.errno];
    return res.status(estado).json({ error: mensaje });
  }
  console.error('ERROR', error.code ?? error.name, error.message);     // la traza se queda en el servidor
  res.status(500).json({ error: 'Error interno' });
}
