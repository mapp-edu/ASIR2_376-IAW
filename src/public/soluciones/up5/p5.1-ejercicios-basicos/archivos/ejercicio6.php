<?php
/*
 * P5.1 · Ejercicio 6. Lista de la compra
 * Array asociativo: la clave es el producto y el valor, su precio (float).
 */
$compra = [
    "Arroz"    => 1.10,
    "Aceite"   => 8.95,
    "Lentejas" => 1.35,
    "Café"     => 4.20,
    "Yogures"  => 2.15,
];

/* Formatea un precio con dos decimales, coma decimal y el símbolo €.
   number_format(numero, decimales, separador decimal, separador de miles) */
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6 · Lista de la compra</title>
</head>
<body>
    <h1>Lista de la compra</h1>
    <ol>
<?php
// foreach con clave => valor: obtenemos a la vez el producto y su precio.
foreach ($compra as $producto => $precio) {
    echo "        <li>$producto: " . euros($precio) . "</li>\n";
    $total += $precio;   // acumulador del total
}
?>
    </ol>
    <p><strong>Total: <?= euros($total) ?></strong></p>
</body>
</html>
