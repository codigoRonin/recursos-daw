<?php
declare(strict_types=1);
// plantillas.php — las herramientas de la UD4, que siguen sirviendo: escapar al pintar y renderizar una vista con sus datos

/** Escapa un valor para imprimirlo dentro de HTML, sea texto o el valor de un atributo. */
function e(string|int|float|null $valor): string {
    return htmlspecialchars((string) $valor);
}

/** Pinta la vista vistas/<nombre>.php, que solo verá las variables de $datos. */
function render(string $vista, array $datos = []): void {
    incluir_aislado(__DIR__ . '/../vistas/' . $vista . '.php', $datos);
}

/** Ejecuta el fichero sin ninguna variable propia a la vista: no tiene parámetros con nombre a propósito. */
function incluir_aislado(): void {
    extract(func_get_arg(1));   // segundo argumento: los datos, convertidos en variables
    require func_get_arg(0);    // primer argumento: la ruta del fichero
}

/** Devuelve como texto lo que la vista habría enviado: la pinta con un búfer de salida abierto. */
function capturar(string $vista, array $datos = []): string {
    ob_start();
    render($vista, $datos);
    return ob_get_clean();
}

/** Devuelve un parámetro como texto recortado; si no viene, o no es un texto, devuelve ''. */
function texto(array $origen, string $clave): string {
    $valor = $origen[$clave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

/** Monta una dirección de la aplicación: empieza siempre por / y codifica su cadena de consulta. */
function url(string $ruta, array $parametros = []): string {
    return $parametros === [] ? $ruta : $ruta . '?' . http_build_query($parametros);
}
