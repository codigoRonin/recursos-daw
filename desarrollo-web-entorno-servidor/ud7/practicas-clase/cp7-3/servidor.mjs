// servidor.mjs — la API de la Asociación de Huertos del Soto. Se arranca desde la carpeta de la práctica con:
//     node --env-file=../.env --watch servidor.mjs
import express from 'express';
import { noEncontrada, manejarErrores } from './middlewares/errores.mjs';
import { hortelanos } from './rutas/hortelanos.mjs';
import { parcelas } from './rutas/parcelas.mjs';
import { zonas } from './rutas/zonas.mjs';

const app = express();

app.use(express.json());
app.use(noEncontrada);
app.use(manejarErrores);

app.use('/api/hortelanos', hortelanos);
app.use('/api/parcelas', parcelas);
app.use('/api/zonas', zonas);

const puerto = Number(process.env.PUERTO ?? 3002);
app.listen(puerto, '127.0.0.1', (error) => {
  if (error) {
    console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
    process.exit(1);
  }
  console.log(`API de los huertos en http://127.0.0.1:${puerto}`);
});
