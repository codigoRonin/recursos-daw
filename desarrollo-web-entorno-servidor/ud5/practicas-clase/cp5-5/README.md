# CP5.5 · El controlador que hacía de todo — ficheros de partida

El enunciado está en la página «Cuaderno de prácticas» de los apuntes del módulo. Abre esta carpeta en VS Code y lanza PHP Server: se sirve `publico/`, así que la dirección es `http://localhost:3000/parcelas`.

| Fichero | Qué es |
|---|---|
| `publico/index.php` | La entrada única, con las fábricas de los controladores |
| `rutas.php` | La tabla de rutas |
| `src/Controladores/PortadaControlador.php` | La portada. Trae el error que hay que cazar |
| `src/Controladores/ParcelasControlador.php` | El controlador que lo hace todo |
| `src/Nucleo/` | El enrutador, la clase base de los controladores y la excepción de «no encontrado». No se modifican |
| `vistas/` | El layout y la vista de las parcelas |
| `funciones/plantillas.php` | Las funciones de pintar de la unidad |
| `datos/parcelas.php` | Las ocho parcelas de la asociación |
