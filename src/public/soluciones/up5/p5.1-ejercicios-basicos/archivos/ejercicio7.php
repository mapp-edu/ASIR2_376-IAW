<?php
/*
 * P5.1 · Ejercicio 7. Estadística de temperaturas
 * Temperaturas máximas de lunes a domingo, en °C.
 * Prueba también con valores que den una media de 20 o más.
 */
$temperaturas = [18.5, 21.0, 19.2, 17.8, 22.4, 16.9, 18.1];

// La máxima y la mínima empiezan con el primer valor: así funciona también
// con temperaturas negativas (empezar en 0 daría un resultado erróneo).
$suma   = 0;
$maxima = $temperaturas[0];
$minima = $temperaturas[0];

foreach ($temperaturas as $t) {
    $suma += $t;
    if ($t > $maxima) {
        $maxima = $t;
    }
    if ($t < $minima) {
        $minima = $t;
    }
}

$media = $suma / count($temperaturas);
$color = ($media < 20) ? 'blue' : 'red';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7 · Temperaturas</title>
</head>
<body>
    <h1 style="color: <?= $color ?>;">Media: <?= number_format($media, 1, ',', '') ?> °C</h1>
    <p>Máxima: <?= number_format($maxima, 1, ',', '') ?> °C</p>
    <p>Mínima: <?= number_format($minima, 1, ',', '') ?> °C</p>
</body>
</html>
