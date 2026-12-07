<?php

/**
 * Temperature.php
 */

declare(strict_types=1);

namespace ChrisDfr\UnitConvert\Temperature;

use ChrisDfr\UnitConvert\Unit\Unit;
use ValueError;

class Temperature extends Unit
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
            'C' => $value,
            'K' => $value - 273.15,
            'F' => ($value - 32) / 1.8,
            default => throw new ValueError("Unité de température inconnue: $from"),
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
            'C' => $value,
            'K' => $value + 273.15,
            'F' => ($value * 1.8) + 32,
            default => throw new ValueError("Unité de température inconnue: $to"),
        };
    }
}
