// servidor.mjs — la API de la Asociación de Huertos del Soto. Se arranca desde la carpeta de la práctica con:
//     node --env-file=../.env --watch servidor.mjs
import express from 'express';
import { hortelanos } from './rutas/hortelanos.mjs';

const app = express();

app.use('/api/hortelanos', hortelanos);

const puerto = Number(process.env.PUERTO ?? 3002);
app.listen(puerto, '127.0.0.1', (error) => {
  if (error) {
    console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
    process.exit(1);
  }
  console.log(`API de los huertos en http://127.0.0.1:${puerto}`);
});
