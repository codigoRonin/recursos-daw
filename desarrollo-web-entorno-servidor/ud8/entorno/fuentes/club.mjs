// fuentes/club.mjs — la fuente propia: la API del club, pedida por HTTP
import { ErrorDeFuente, pedirJson } from './pedir.mjs';

const CLUB = process.env.CLUB_URL;
const QUIEN = 'La API del club';

export function unaSalida(id) {
  return pedirJson(`${CLUB}/api/salidas/${id}`, QUIEN);
}

// La API contesta de cinco en cinco: hay que pasar las páginas hasta tenerlas todas
export async function todasLasSalidas() {
  const salidas = [];
  let total;
  let pagina = 1;
  do {
    const cuerpo = await pedirJson(`${CLUB}/api/salidas?pagina=${pagina}`, QUIEN);
    if (!Array.isArray(cuerpo?.datos)) throw new ErrorDeFuente(502, `${QUIEN} ha contestado algo que no se esperaba`);
    if (cuerpo.datos.length === 0) break;                   // si una página viene vacía, no hay más
    salidas.push(...cuerpo.datos);
    total = cuerpo.total;
    pagina += 1;
  } while (salidas.length < total);
  return salidas;
}
