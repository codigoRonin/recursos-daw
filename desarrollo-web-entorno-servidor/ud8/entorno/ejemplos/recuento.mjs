// ejemplos/recuento.mjs — los tres recuentos de la memoria: node --env-file=.env ejemplos/recuento.mjs
const respuesta = await fetch(`http://127.0.0.1:${process.env.PUERTO}/api/memoria`);
const { total, con_tiempo, sin_tiempo } = await respuesta.json();
const { recibidas } = await (await fetch(`${process.env.TIEMPO_URL}/_contador`)).json();
console.log(`código ${respuesta.status} · total ${total} · con tiempo ${con_tiempo} · sin tiempo ${sin_tiempo} · peticiones recibidas por el servicio del tiempo: ${recibidas}`);
