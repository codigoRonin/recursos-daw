// publico/calendario.js — se ejecuta en el navegador: pide las salidas a la API y las pinta
const lista = document.querySelector('#lista');
const aviso = document.querySelector('#aviso');
const desplegable = document.querySelector('#dificultad');

async function pintar() {
  const filtro = desplegable.value ? `?dificultad=${encodeURIComponent(desplegable.value)}` : '';
  aviso.textContent = 'Cargando…';
  lista.replaceChildren();
  try {
    const respuesta = await fetch(`/api/salidas${filtro}`);
    const cuerpo = await respuesta.json();
    if (!respuesta.ok) {                                  // fetch no falla con un 400 o un 500: hay que mirarlo
      aviso.textContent = `La API ha contestado ${respuesta.status}: ${cuerpo.error}`;
      return;
    }
    for (const salida of cuerpo.datos) {
      const elemento = document.createElement('li');
      elemento.textContent = `${salida.fecha} · ${salida.nombre} · ${salida.plazas - salida.inscritos} plazas libres`;
      lista.append(elemento);                             // textContent: lo que llega se pinta como texto, nunca como HTML
    }
    aviso.textContent = `${cuerpo.datos.length} de ${cuerpo.total} salidas`;
  } catch (error) {
    aviso.textContent = 'No se ha podido hablar con la API. ¿Está en marcha?';
  }
}

desplegable.addEventListener('change', pintar);
pintar();
