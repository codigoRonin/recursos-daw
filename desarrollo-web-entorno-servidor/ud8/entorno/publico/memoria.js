// publico/memoria.js — se ejecuta en el navegador: pide la memoria a NUESTRO servidor y la pinta
const aviso = document.querySelector('#aviso');

function celda(fila, valor, unidad = '') {
  fila.insertCell().textContent = valor === null || valor === undefined ? '—' : `${valor.toLocaleString('es-ES')}${unidad}`;
}

try {
  const respuesta = await fetch('/api/memoria');
  const memoria = await respuesta.json();
  if (!respuesta.ok) throw new Error(memoria.error);
  for (const dato of memoria.datos) {
    const fila = document.querySelector('#filas').insertRow();
    celda(fila, dato.fecha);
    celda(fila, dato.salida);
    celda(fila, dato.lugar);
    celda(fila, dato.altitud_m, ' m');
    celda(fila, dato.tiempo?.maxima, ' °C');
    celda(fila, dato.tiempo?.minima, ' °C');
    celda(fila, dato.tiempo?.lluvia_mm, ' mm');
  }
  aviso.textContent = `${memoria.total} salidas, ${memoria.con_tiempo} con el tiempo que hizo`;
  document.querySelector('#fuentes').textContent = 'Fuentes: ' + memoria.fuentes.join(' · ');
} catch (error) {
  aviso.textContent = 'No se ha podido cargar la memoria: ' + error.message;
}
