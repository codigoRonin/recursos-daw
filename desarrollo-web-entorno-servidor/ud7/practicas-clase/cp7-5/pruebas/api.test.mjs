// pruebas/api.test.mjs — pruebas de la API de los huertos. Se lanzan desde la carpeta de la práctica, con la API en marcha:
//     node --env-file=../.env --test --test-reporter=spec
import { test } from 'node:test';
import assert from 'node:assert/strict';

const API = `http://127.0.0.1:${process.env.PUERTO ?? 3002}`;
const conToken = { 'Content-Type': 'application/json', Authorization: `Bearer ${process.env.API_TOKEN}` };

test('hay seis hortelanos', async () => {
  const cuerpo = await (await fetch(`${API}/api/hortelanos`)).json();
  assert.equal(cuerpo.total, 6);
});

test('se puede dar de alta a un hortelano', async () => {
  const respuesta = await fetch(`${API}/api/hortelanos`, {
    method: 'POST', headers: conToken, body: JSON.stringify({ nombre: 'Marta Cinca', alta: '2027-02-06' }),
  });
  assert.equal(respuesta.status, 201);
});
