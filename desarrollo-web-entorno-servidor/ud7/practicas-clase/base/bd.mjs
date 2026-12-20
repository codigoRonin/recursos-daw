// bd.mjs — el grupo de conexiones con la base de datos huerto, creado en un solo sitio. Lo piden todas las prácticas.
import mysql from 'mysql2/promise';

export const bd = mysql.createPool({
  host: process.env.BD_HOST,
  port: Number(process.env.BD_PUERTO),
  database: process.env.BD_NOMBRE,
  user: process.env.BD_USUARIO,                // el usuario de las prácticas: nunca root
  password: process.env.BD_CLAVE,              // viene del .env
  allowPublicKeyRetrieval: true,               // el servidor está en este mismo equipo
  connectionLimit: 5,
});
