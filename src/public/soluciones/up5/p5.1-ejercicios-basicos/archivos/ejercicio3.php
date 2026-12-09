<?php
/*
 * P5.1 · Ejercicio 3. Saludo según la hora
 * Usa la hora del servidor. Para probar otros tramos, cambia temporalmente
 * $hora por un valor fijo (5, 6, 13, 14, 20, 21).
 */

// Sin zona horaria, PHP usa la de php.ini (a menudo UTC) y el saludo saldría
// con una o dos horas de desfase.
date_default_timezone_set('Europe/Madrid');

$hora = (int) date('G');          // hora de 0 a 23, sin cero delante

if ($hora >= 6 && $hora <= 13) {
    $saludo = "Buenos días";
} elseif ($hora >= 14 && $hora <= 20) {
    $saludo = "Buenas tardes";
} else {
    $saludo = "Buenas noches";    // de 21 a 23 y de 0 a 5
}

$fechaHora = date('d/m/Y – H:i'); // formato dd/mm/aaaa – hh:mm
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 · Saludo</title>
</head>
<body>
    <h1><?= $saludo ?></h1>
    <p><?= $fechaHora ?></p>
</body>
</html>
