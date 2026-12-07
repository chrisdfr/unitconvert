<?php

/**
 * Mass.php
 */

declare(strict_types=1);

namespace ChrisDfr\UnitConvert\Mass;

use ChrisDfr\UnitConvert\Unit\Unit;
use ValueError;

class Mass extends Unit
{
    /**
     * Convertit une valeur en l'unité de base
     * 
     * @param float $value
     * La valeur à convertir
     * @param string $from
     * L'unité de base
     * @throws ValueError
     * Lance une exception ValueError si une unité est inconnue
     * @return float
     */
    protected static function convertToBase(float $value, string $from): float
    {
        return match(strtoupper($from)) {
            'MG'  => $value / 1000,
            'CG'  => $value / 100,
            'DG'  => $value / 10,
            'G'   => $value,
            'DAG' => $value * 10,
            'HG'  => $value * 100,
            'KG'  => $value * 1000,
            'TO'  => $value * pow(10, 6),
            default => throw new ValueError("Unité de inconnue: $from"),
        };
    }

    /**
     * Convertit une unité de base en une autre unité
     * 
     * @param float $value
     * La valeur à convertir
     * @param string $to
     * L'unité que l'on veut
     * @throws ValueError
     * Lance une exception ValueError si une unité est inconnue
     * @return float
     */
    protected static function convertBaseTo(float $value, string $to): float
    {
        return match(strtoupper($to)) {
            'MG'  => $value * 1000,
            'CG'  => $value * 100,
            'DG'  => $value * 10,
            'G'   => $value,
            'DAG' => $value / 10,
            'HG'  => $value / 100,
            'KG'  => $value / 1000,
            'TO'  => $value / pow(10, 6),
            default => throw new ValueError("Unité de inconnue: $to"),
        };
    }
}
