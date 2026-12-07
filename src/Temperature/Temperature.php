<?php

/**
 * Temperature.php
 */

declare(strict_types=1);

namespace ChrisDfr\UnitConvert\Temperature;

use ValueError;

class Temperature
{
    /**
     * Converti une unité de température en une autre
     * 
     * @param float $temp
     * La température à convertir
     * @param string $from
     * L'unité de base
     * @param string $to
     * L'unité que l'on veut
     * @param int $precision = 2
     * [optionnel] Le nombre de décimales à arrondir
     * @return float
     */
    public static function convert(float $temp, string $from, string $to, int $precision = 2): float
    {
        $celsius = self::convertToCelsius($temp, $from);
        $value = self::converCelsiusTo($celsius, $to);

        return round($value, $precision);
    }

    /**
     * Converti une température en degrés celsius
     * 
     * @param float $temp
     * La température à convertir
     * @param string $from
     * L'unité de base
     * @throws ValueError
     * Lance une exception ValueError si une unité de température est inconnue
     * @return float
     */
    protected static function convertToCelsius(float $temp, string $from): float
    {
        return match(strtoupper($from)) {
            'C' => $temp,
            'K' => $temp - 273.15,
            'F' => ($temp - 32) / 1.8,
            default => throw new ValueError("Unité de température inconnue: $from"),
        };
    }

    /**
     * Converti des degrés celsius en une autre unité de température
     * 
     * @param float $temp
     * La température à convertir
     * @param string $to
     * L'unité que l'on veut
     * @throws ValueError
     * Lance une exception ValueError si une unité de température est inconnue
     * @return float
     */
    protected static function converCelsiusTo(float $temp, string $to): float
    {
        return match(strtoupper($to)) {
            'C' => $temp,
            'K' => $temp + 273.15,
            'F' => ($temp * 1.8) + 32,
            default => throw new ValueError("Unité de température inconnue: $to"),
        };
    }
}
