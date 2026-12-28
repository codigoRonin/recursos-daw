// pruebas/api.test.mjs — verifica la API desde fuera, con peticiones de verdad. Se lanza con: npm test
// La API tiene que estar en marcha en otro terminal. No deja rastro: lo que crea, lo borra.
import { test } from 'node:test';
import assert from 'node:assert/strict';

const API = `http://127.0.0.1:${process.env.PUERTO ?? 3001}`;
const conToken = { 'Content-Type': 'application/json', Authorization: `Bearer ${process.env.API_TOKEN}` };

async function recuento() {
  const salidas = await (await fetch(`${API}/api/salidas`)).json();
  const apuntados = await (await fetch(`${API}/api/salidas/3/inscripciones`)).json();
  const tercera = await (await fetch(`${API}/api/salidas/3`)).json();
  return { salidas: salidas.total, apuntados: apuntados.total, inscritos: tercera.inscritos };
}

test('la lista contesta 200, en JSON y con su total', async () => {
  const respuesta = await fetch(`${API}/api/salidas`);
  assert.equal(respuesta.status, 200);
  assert.match(respuesta.headers.get('content-type'), /^application\/json/);
  const cuerpo = await respuesta.json();
  assert.equal(cuerpo.datos.length, Math.min(cuerpo.total, cuerpo.por_pagina));
});

test('el filtro solo trae lo que se pide', async () => {
  const cuerpo = await (await fetch(`${API}/api/salidas?dificultad=alta`)).json();
  assert.ok(cuerpo.datos.every((salida) => salida.dificultad === 'alta'));
});

test('una dificultad inventada contesta 400', async () => {
  assert.equal((await fetch(`${API}/api/salidas?dificultad=imposible`)).status, 400);
});

test('la fecha llega como texto, con su día', async () => {
  const salida = await (await fetch(`${API}/api/salidas/3`)).json();
  assert.match(salida.fecha, /^\d{4}-\d{2}-\d{2}$/);
});

test('lo que no existe contesta 404', async () => {
  assert.equal((await fetch(`${API}/api/salidas/999999`)).status, 404);
  assert.equal((await fetch(`${API}/api/salidas/abc`)).status, 404);
});

test('sin token no se crea nada', async () => {
  const antes = await recuento();
  const respuesta = await fetch(`${API}/api/salidas`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ nombre: 'Prueba', fecha: '2027-03-07', dificultad: 'baja', plazas: 10 }),
  });
  assert.equal(respuesta.status, 401);
  assert.deepEqual(await recuento(), antes);
});

test('unos datos imposibles contestan 422 y dicen qué campo', async () => {
  const respuesta = await fetch(`${API}/api/salidas`, {
    method: 'POST', headers: conToken,
    body: JSON.stringify({ nombre: 'Prueba', fecha: '2027-03-07', dificultad: 'extrema', plazas: 10 }),
  });
  assert.equal(respuesta.status, 422);
  assert.ok('dificultad' in (await respuesta.json()).campos);
});

test('crear, apuntar, repetir, dar de baja y borrar: todo vuelve a su sitio', async () => {
  const antes = await recuento();
  const creada = await fetch(`${API}/api/salidas`, {
    method: 'POST', headers: conToken,
    body: JSON.stringify({ nombre: 'Salida de las pruebas', fecha: '2027-03-07', dificultad: 'baja', plazas: 1 }),
  });
  assert.equal(creada.status, 201);
  const direccion = creada.headers.get('location');
  assert.match(direccion, /^\/api\/salidas\/\d+$/);

  const apuntar = (usuario) => fetch(`${API}${direccion}/inscripciones`, {
    method: 'POST', headers: conToken, body: JSON.stringify({ usuario }),
  });
  assert.equal((await apuntar('nadie')).status, 422);                 // no existe: la plaza no se queda ocupada
  assert.equal((await (await fetch(`${API}${direccion}`)).json()).inscritos, 0);
  assert.equal((await apuntar('lucia.ramos')).status, 201);
  assert.equal((await apuntar('jorge.aisa')).status, 409);            // solo había una plaza
  assert.equal((await fetch(`${API}${direccion}`, { method: 'DELETE', headers: conToken })).status, 409);   // tiene inscripciones

  const baja = await fetch(`${API}${direccion}/inscripciones/lucia.ramos`, { method: 'DELETE', headers: conToken });
  assert.equal(baja.status, 204);
  assert.equal((await fetch(`${API}${direccion}`, { method: 'DELETE', headers: conToken })).status, 204);
  assert.equal((await fetch(`${API}${direccion}`)).status, 404);
  assert.deepEqual(await recuento(), antes);
});
