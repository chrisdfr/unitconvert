<?php

/**
 * Unit.php
 */

declare(strict_types=1);

namespace ChrisDfr\UnitConvert\Unit;

use ValueError;

abstract class Unit
{
   /**
     * Convertit une unité en une autre 
     * 
     * @param float $value
     * La valeur à convertir
     * @param string $from
     * L'unité de base
     * @param string $to
     * L'unité que l'on veut
     * @param int $precision = 2
     * [optionnel] Le nombre de décimales à arrondir
     * @return float
     */
    final public static function convert(float $value, string $from, string $to, int $precision = 2): float
    {
        $base = static::convertBaseTo($value, $from);
        $result = static::convertBaseTo($base, $to);

        return round($result, $precision);
    }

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
    abstract protected static function convertToBase(float $value, string $from): float;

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
    abstract protected static function convertBaseTo(float $value, string $to): float;
}
