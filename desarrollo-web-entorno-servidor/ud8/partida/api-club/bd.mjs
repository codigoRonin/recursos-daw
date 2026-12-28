// bd.mjs — el grupo de conexiones con la base de datos, creado en un solo sitio. Lo importa quien lo necesita.
import mysql from 'mysql2/promise';

export const bd = mysql.createPool({
  host: process.env.BD_HOST,
  port: Number(process.env.BD_PUERTO),
  database: process.env.BD_NOMBRE,
  user: process.env.BD_USUARIO,                // el usuario de la aplicación: nunca root
  password: process.env.BD_CLAVE,              // viene del .env, que no se sube
  allowPublicKeyRetrieval: true,               // el servidor está en este mismo equipo: apartado 4
  dateStrings: true,                           // las fechas llegan como texto: '2026-10-18'
  connectionLimit: 5,
});
