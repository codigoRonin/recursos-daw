<?php
declare(strict_types=1);

namespace Huerto\Modelo;

/** Los turnos de riego de un día en la acequia. Las horas se dan en minutos desde medianoche: las 7:30 son 450. */
class Turnos
{
    public const MAXIMO = 90;                                  // minutos seguidos que puede regar una parcela

    /** @var array<int, array{ref: string, desde: int, hasta: int}> */
    private array $reservados = [];

    /**
     * Reserva un turno para la parcela $ref, de $desde a $desde + $minutos.
     *
     * @throws TurnoNoValido si dura demasiado, si esa parcela ya riega ese día o si se pisa con otro turno
     */
    public function reservar(string $ref, int $desde, int $minutos): void
    {
        if ($minutos < 1 || $minutos > self::MAXIMO) {
            throw new TurnoNoValido("Un turno dura entre 1 y " . self::MAXIMO . " minutos: $minutos");
        }
        $hasta = $desde + $minutos;
        foreach ($this->reservados as $turno) {
            if ($turno['ref'] === $ref) {
                throw new TurnoNoValido("La parcela $ref ya tiene turno hoy.");
            }
            if ($desde <= $turno['hasta'] && $hasta >= $turno['desde']) {
                throw new TurnoNoValido("Se pisa con el turno de {$turno['ref']}.");
            }
        }
        $this->reservados[] = ['ref' => $ref, 'desde' => $desde, 'hasta' => $hasta];
    }

    /** Minutos de agua reservados en el día. */
    public function minutosReservados(): int
    {
        $total = 0;
        foreach ($this->reservados as $turno) {
            $total += $turno['hasta'] - $turno['desde'];
        }
        return $total;
    }
}
