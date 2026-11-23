<?php
declare(strict_types=1);
// Parcela.php — una parcela del huerto, tal como la escribió el secretario

class Parcela
{
    public function __construct(
        public string $ref,
        public string $zona,
        public int $superficie,
        public string $riego,
        public ?string $socio = null,
    ) {
    }

    public function cuota(): float
    {
        return $this->superficie * 0.5 + ($this->riego === 'manta' ? 15 : 0);
    }
}
