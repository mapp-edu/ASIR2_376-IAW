<?php
/*
 * P5.1 · Ejercicio 4. Fila de números
 * Dato de partida: $limite. Casos de prueba: 10, 1 (una sola celda), 0 (ninguna).
 */
$limite = 10;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 · Fila de números</title>
    <style>
        table { border-collapse: collapse; }
        td { border: 1px solid #333; padding: 6px 10px; text-align: center; }
        .par { background: #cde8e5; }
    </style>
</head>
<body>
    <h1>Números del 1 al <?= $limite ?></h1>
<?php if ($limite < 1): ?>
    <p>No hay números que mostrar.</p>
<?php else: ?>
    <table>
        <tr>
<?php
// for: se conoce de antemano cuántas vueltas hay (de 1 a $limite).
for ($i = 1; $i <= $limite; $i++) {
    // Las celdas pares llevan una clase con otro color de fondo.
    $clase = ($i % 2 === 0) ? ' class="par"' : '';
    echo "            <td$clase>$i</td>\n";
}
?>
        </tr>
    </table>
<?php endif; ?>
</body>
</html>
