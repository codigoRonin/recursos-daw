// fuentes/pedir.mjs — pedir JSON a otra máquina sin fiarse de ella. Lo usan las demás fuentes

// Un fallo que no es nuestro: lleva el código con el que contestará nuestra aplicación
export class ErrorDeFuente extends Error {
  constructor(estado, mensaje, cabeceras = {}) {
    super(mensaje);
    this.estado = estado;
    this.cabeceras = cabeceras;
  }
}

// Devuelve los datos, o null si la otra máquina dice que eso no existe. Con cualquier otro fallo, lanza un ErrorDeFuente
export async function pedirJson(direccion, quien, espera = 1500) {
  let respuesta;
  try {
    respuesta = await fetch(direccion, { signal: AbortSignal.timeout(espera) });
  } catch (error) {
    if (error.name === 'TimeoutError') throw new ErrorDeFuente(504, `${quien} tarda demasiado`);
    throw new ErrorDeFuente(502, `${quien} no contesta`);
  }
  if (respuesta.status === 404) return null;
  if (!respuesta.ok) throw new ErrorDeFuente(502, `${quien} ha contestado un error`);
  try {
    return await respuesta.json();
  } catch (error) {
    if (error.name === 'TimeoutError') throw new ErrorDeFuente(504, `${quien} tarda demasiado`);
    throw new ErrorDeFuente(502, `${quien} ha contestado algo que no es JSON`);
  }
}
