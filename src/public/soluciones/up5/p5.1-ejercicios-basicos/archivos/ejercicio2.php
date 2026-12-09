<?php
/*
 * P5.1 · Ejercicio 2. Calificación con texto
 * Dato de partida: una nota entera de 0 a 10 en $nota.
 * Casos de prueba: 0, 4, 5, 6, 7, 8, 9, 10 (límites de cada tramo), -1 y 11 (fuera de rango).
 */
$nota = 7;

// Primero se comprueba el rango: así el match solo recibe notas válidas.
if ($nota < 0 || $nota > 10) {
    $calificacion = null;
} else {
    // match (PHP 8) compara con === y devuelve un valor. Se pueden agrupar
    // varios valores en un mismo brazo separándolos con comas.
    $calificacion = match ($nota) {
        0, 1, 2, 3, 4 => "Insuficiente",
        5             => "Suficiente",
        6             => "Bien",
        7, 8          => "Notable",
        9, 10         => "Sobresaliente",
    };
}

/* Alternativa equivalente con switch (compara con ==, necesita break):
switch ($nota) {
    case 0: case 1: case 2: case 3: case 4: $calificacion = "Insuficiente"; break;
    case 5:  $calificacion = "Suficiente"; break;
    case 6:  $calificacion = "Bien"; break;
    case 7: case 8: $calificacion = "Notable"; break;
    case 9: case 10: $calificacion = "Sobresaliente"; break;
}
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 · Calificación</title>
</head>
<body>
    <h1>Calificación</h1>
<?php if ($calificacion === null): ?>
    <p style="color: red;">La nota <?= $nota ?> está fuera del rango 0–10.</p>
<?php else: ?>
    <p><strong><?= $nota ?>: <?= $calificacion ?></strong></p>
<?php endif; ?>
</body>
</html>
