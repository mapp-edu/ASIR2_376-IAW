<?php
/*
 * P5.1 · Ejercicio 5. Tablas de multiplicar
 * Dato de partida: el array $tablas. Prueba también con [9] o con [2, 5, 10].
 */
$tablas = [3, 7];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5 · Tablas de multiplicar</title>
    <style>
        table { border-collapse: collapse; margin: 0 1em 1em 0; display: inline-table; }
        th, td { border: 1px solid #333; padding: 4px 12px; text-align: center; }
    </style>
</head>
<body>
    <h1>Tablas de multiplicar</h1>
<?php
// Bucle externo: una tabla por cada número del array (foreach recorre el array).
foreach ($tablas as $n) {
    echo "    <table>\n";
    echo "        <tr><th colspan=\"2\">Tabla del $n</th></tr>\n";
    // Bucle interno: diez filas, por eso for.
    for ($i = 1; $i <= 10; $i++) {
        echo "        <tr><td>$n × $i</td><td>" . ($n * $i) . "</td></tr>\n";
    }
    echo "    </table>\n";
}
?>
</body>
</html>
