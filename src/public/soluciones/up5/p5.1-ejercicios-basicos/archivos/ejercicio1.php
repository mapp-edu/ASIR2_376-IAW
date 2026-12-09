<?php
/*
 * P5.1 · Ejercicio 1. Múltiplo de tres
 * Dato de partida: un número entero en $numero. Cambia su valor para probar.
 * Casos de prueba: 12 (sí), 7 (no), 0 (sí: 0 es múltiplo de cualquier número), -9 (sí).
 */
$numero = 12;

// El operador % da el resto de la división entera. Si el resto entre 3 es 0,
// el número es múltiplo de 3. Se usa === porque los dos lados son enteros.
if ($numero % 3 === 0) {
    $mensaje = "$numero es múltiplo de 3";
} else {
    $mensaje = "$numero no es múltiplo de 3";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 · Múltiplo de tres</title>
</head>
<body>
    <!-- PHP solo escribe el texto del h2: el navegador recibe HTML sin código PHP -->
    <h2><?= $mensaje ?></h2>
</body>
</html>
