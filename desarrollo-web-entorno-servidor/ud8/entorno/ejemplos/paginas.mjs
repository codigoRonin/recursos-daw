// ejemplos/paginas.mjs — una página, y todas
import { todasLasSalidas } from '../fuentes/club.mjs';

const primera = await (await fetch(`${process.env.CLUB_URL}/api/salidas`)).json();
console.log(`la primera página trae ${primera.datos.length}, y total dice ${primera.total}`);
console.log('pasando las páginas:', (await todasLasSalidas()).length);
