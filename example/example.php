<?php

/**
 * Example.php
 */

declare(strict_types=1);

// Autoload de Composer
require dirname(__DIR__) . "/vendor/autoload.php";

use ChrisDfr\UnitConvert\Temperature\Temperature;

define("LF", PHP_EOL);

echo '1°C = ', Temperature::convert(1, 'C', 'K'), 'K', LF;
echo '1°C = ', Temperature::convert(1, 'C', 'F'), '°F', LF;
echo '1K  = ', Temperature::convert(1, 'K', 'F'), '°F', LF;
