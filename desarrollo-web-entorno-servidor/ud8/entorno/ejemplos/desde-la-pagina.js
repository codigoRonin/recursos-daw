// ejemplos/desde-la-pagina.js — para pegar en la consola del navegador (F12): la petición, hecha por una página
fetch('http://127.0.0.1:3004/v1/archive?latitude=42.57&longitude=0.06&start_date=2026-10-18&end_date=2026-10-18&daily=temperature_2m_max&apikey=UNA-CLAVE-INVENTADA')
  .then((respuesta) => respuesta.json())
  .then((cuerpo) => console.log('La página lo ha leído:', cuerpo.daily.time[0]))
  .catch((error) => console.log('El navegador no lo entrega:', error.name));
