// ejemplos/probar-tiempo.mjs — prueba tu fuentes/tiempo.mjs: el tiempo que hizo en Fanlo, de donde parte la salida 3
import { ErrorDeFuente } from '../fuentes/pedir.mjs';
import { tiempoDe } from '../fuentes/tiempo.mjs';

const fanlo = { codigo: '22107000000', latitud: 42.58707013, longitud: -0.021242787 };
try {
  console.log(await tiempoDe(fanlo, process.argv[2] ?? '2026-10-18'));
} catch (error) {
  if (!(error instanceof ErrorDeFuente)) throw error;            // si no es de una fuente, es un fallo de tu código
  const cabeceras = Object.entries(error.cabeceras).map(([nombre, valor]) => ` · ${nombre}: ${valor}`).join('');
  console.log(`Contestaríamos ${error.estado}: ${error.message}${cabeceras}`);
}
