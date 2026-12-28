// ejemplos/dependencias.mjs — cuántos paquetes trae cada dependencia, leído en package-lock.json
import { readFileSync } from 'node:fs';

const { packages } = JSON.parse(readFileSync('package-lock.json', 'utf8'));
function arbol(nombre, vistos = new Set()) {
  if (!packages['node_modules/' + nombre] || vistos.has(nombre)) return vistos;
  vistos.add(nombre);
  for (const otra of Object.keys(packages['node_modules/' + nombre].dependencies ?? {})) arbol(otra, vistos);
  return vistos;
}
for (const nombre of Object.keys(packages[''].dependencies)) {
  console.log(`${nombre} · paquetes que instala, con él: ${arbol(nombre).size} · licencia ${packages['node_modules/' + nombre].license}`);
}
