// servidor.mjs — la API de la Asociación de Huertos del Soto. Se arranca desde la carpeta de la práctica con:
//     node --env-file=../.env --watch servidor.mjs
import express from 'express';
import { contar, cuenta } from './middlewares/contador.mjs';
import { tokenParaEscribir } from './middlewares/token.mjs';
import { noEncontrada, manejarErrores } from './middlewares/errores.mjs';
import { hortelanos } from './rutas/hortelanos.mjs';
import { parcelas } from './rutas/parcelas.mjs';
import { zonas } from './rutas/zonas.mjs';

const app = express();

app.use(contar);                                       // 1. cuenta cada petición
app.use(express.json());                               // 2. si el cuerpo es JSON, lo deja en req.body
app.use(tokenParaEscribir);                            // 3. para todo lo que no sea leer, el token

app.use('/api/hortelanos', hortelanos);                // 4. las rutas
app.use('/api/parcelas', parcelas);
app.use('/api/zonas', zonas);
app.get('/api/estado', (req, res) => res.json({ peticiones: cuenta.peticiones, desde: cuenta.desde }));

app.use(noEncontrada);                                 // 5. lo que nadie ha contestado
app.use(manejarErrores);                               // 6. lo que ha fallado: siempre el último

const puerto = Number(process.env.PUERTO ?? 3002);
app.listen(puerto, '127.0.0.1', (error) => {
  if (error) {
    console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
    process.exit(1);
  }
  console.log(`API de los huertos en http://127.0.0.1:${puerto}`);
});
