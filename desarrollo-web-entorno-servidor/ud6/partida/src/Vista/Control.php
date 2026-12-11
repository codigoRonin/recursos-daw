<?php
declare(strict_types=1);

namespace Club\Vista;

/** Un control de servidor: un objeto que sabe convertirse en HTML, ya escapado. */
interface Control
{
    public function pintar(): string;
}
