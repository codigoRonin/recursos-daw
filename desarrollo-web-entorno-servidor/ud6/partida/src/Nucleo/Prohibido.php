<?php
declare(strict_types=1);

namespace Club\Nucleo;

/** Quien lo pide no puede hacerlo. La entrada única la convierte en un 403. */
class Prohibido extends \RuntimeException
{
}
