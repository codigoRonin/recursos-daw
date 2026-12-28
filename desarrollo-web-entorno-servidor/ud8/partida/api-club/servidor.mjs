// servidor.mjs — la API del Club de Montaña Os Ibones. Se arranca desde ud7/ con: npm start
import express from 'express';
import { readFileSync } from 'node:fs';
import swaggerUi from 'swagger-ui-express';
import { registro } from './middlewares/registro.mjs';
import { cors } from './middlewares/cors.mjs';
import { noEncontrada, manejarErrores } from './middlewares/errores.mjs';
import { salidas } from './rutas/salidas.mjs';

const app = express();
app.disable('x-powered-by');                                   // la respuesta no dice con qué está hecha

app.use(registro);                                             // 1. apunta cada petición
app.use(cors);                                                 // 2. dice qué otras páginas pueden leer las respuestas
app.use(express.json());                                       // 3. si el cuerpo es JSON, lo deja en req.body
app.use(express.static('publico'));                            // 4. la página que consume la API

app.use('/api/salidas', salidas);                              // 5. las rutas

const contrato = JSON.parse(readFileSync('openapi.json', 'utf8'));
app.get('/openapi.json', (req, res) => res.json(contrato));    // 6. el contrato, tal cual
app.use('/docs', swaggerUi.serve, swaggerUi.setup(contrato));  //    y la documentación que se puede probar

app.use(noEncontrada);                                         // 7. lo que nadie ha contestado
app.use(manejarErrores);                                       // 8. lo que ha fallado: siempre el último

const puerto = Number(process.env.PUERTO ?? 3001);
app.listen(puerto, '127.0.0.1', (error) => {
  if (error) {
    console.error(`No arranca: ${error.code}. ¿Hay otro programa en el puerto ${puerto}?`);
    process.exit(1);
  }
  console.log(`API del club en http://127.0.0.1:${puerto}`);
});
