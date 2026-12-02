<?php
declare(strict_types=1);

/*
 * APARTADO 7 - Funciones que trabajan con arrays
 * Dos modelos:
 *  1) Recibe un array y devuelve UN VALOR (un total, un conteo, una media...)
 *  2) Recibe un array y devuelve OTRO ARRAY (filtrado, un elemento, un resumen...)
 * El array entra "por copia": lo que haga dentro de la función no modifica
 * el array original de fuera.
 */

// Catálogo de la tienda (el mismo para todos los ejercicios)
$productes = [
    ['nom' => 'Teclat mecanic RGB',   'categoria' => 'teclats',   'preu' => 79.90,  'estoc' => 4],
    ['nom' => 'Ratoli vertical',      'categoria' => 'ratolins',  'preu' => 29.95,  'estoc' => 7],
    ['nom' => 'Monitor 27" QHD',      'categoria' => 'monitors',  'preu' => 289.00, 'estoc' => 0],
    ['nom' => 'Auriculars ANC',       'categoria' => 'audio',     'preu' => 129.00, 'estoc' => 2],
    ['nom' => 'Hub USB-C 7 en 1',     'categoria' => 'accessoris','preu' => 34.90,  'estoc' => 20],
    ['nom' => 'Suport per a portatil','categoria' => 'accessoris','preu' => 24.50,  'estoc' => 0],
];

// ================= EJERCICIO 1: funciones que devuelven un valor =================

/**
 * Suma preu x estoc de todos los productos (valor total del almacén).
 *
 * @param array $productes Lista de productos
 * @return float Valor total del stock, con 2 decimales
 */
function valorEstoc(array $productes): float
{
    $total = 0.0;
    foreach ($productes as $item) {
        $total += $item['preu'] * $item['estoc']; // precio por unidades de cada producto
    }
    return round($total, 2);
}

/**
 * Cuenta cuántos productos tienen el stock a cero.
 *
 * @param array $productes Lista de productos
 * @return int Número de productos agotados
 */
function quantsEsgotats(array $productes): int
{
    $comptador = 0;
    foreach ($productes as $item) {
        if ($item['estoc'] === 0) {
            $comptador++;
        }
    }
    return $comptador;
}

/**
 * Calcula el precio medio de los productos.
 *
 * @param array $productes Lista de productos
 * @return float Precio medio con 2 decimales (0 si el array está vacío)
 */
function preuMitja(array $productes): float
{
    // Si no hay productos, dividir entre count()=0 daría error: salgo antes con 0
    if (count($productes) === 0) {
        return 0.0;
    }
    $suma = 0.0;
    foreach ($productes as $item) {
        $suma += $item['preu'];
    }
    return round($suma / count($productes), 2);
}

// ================= EJERCICIO 2: funciones que devuelven un array =================

/**
 * Devuelve solo los productos que tienen stock.
 *
 * @param array $productes Lista de productos
 * @return array Productos con estoc mayor que 0
 */
function nomesDisponibles(array $productes): array
{
    $res = [];
    foreach ($productes as $item) {
        if ($item['estoc'] > 0) {
            $res[] = $item; // [] añade el producto al final del array resultado
        }
    }
    return $res;
}

/**
 * Devuelve el producto entero con el precio más alto.
 *
 * @param array $productes Lista de productos
 * @return array El producto más caro (array vacío si no hay productos)
 */
function elMesCar(array $productes): array
{
    $mesCar = [];
    foreach ($productes as $item) {
        // Si aún no tengo ninguno, me quedo con este; si no, solo si es más caro
        if ($mesCar === [] || $item['preu'] > $mesCar['preu']) {
            $mesCar = $item;
        }
    }
    return $mesCar;
}

/**
 * Crea un resumen del catálogo como array asociativo.
 *
 * @param array $productes Lista de productos
 * @return array Claves: total, disponibles y mes_car (nombre del más caro)
 */
function resumCataleg(array $productes): array
{
    $mesCar = elMesCar($productes);   // reutilizo la función anterior en vez de repetir código

    return [
        'total'       => count($productes),
        'disponibles' => count(nomesDisponibles($productes)),
        'mes_car'     => $mesCar['nom'] ?? 'cap', // ?? = si no existe, uso 'cap'
    ];
}

// Calculo los resultados antes del HTML para mostrarlos después
$resum = resumCataleg($productes);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 7 · Funcions que treballen amb arrays</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 7 · Funcions que treballen amb arrays</h2>

    <h3>Exercici 1 · Funcions que tornen un valor</h3>
    <ul>
        <li>valorEstoc(): <?php echo number_format(valorEstoc($productes), 2, ',', '.'); ?> €</li>
        <li>quantsEsgotats(): <?php echo quantsEsgotats($productes); ?></li>
        <li>preuMitja(): <?php echo number_format(preuMitja($productes), 2, ',', '.'); ?> €</li>
        <!-- Prueba con array vacío: devuelve 0 en vez de dar error de división entre cero -->
        <li>preuMitja([]): <?php echo preuMitja([]); ?></li>
    </ul>

    <h3>Exercici 2 · Funcions que tornen un array</h3>

    <p><strong>nomesDisponibles():</strong></p>
    <ul>
        <?php foreach (nomesDisponibles($productes) as $item): ?>
            <li><?php echo htmlspecialchars($item['nom']); ?> (<?php echo $item['estoc']; ?> unitats)</li>
        <?php endforeach; ?>
    </ul>

    <?php $car = elMesCar($productes); ?>
    <p><strong>elMesCar():</strong>
        <?php echo htmlspecialchars($car['nom']); ?> ·
        <?php echo number_format($car['preu'], 2, ',', '.'); ?> €</p>

    <p><strong>resumCataleg():</strong></p>
    <ul class="resum">
        <?php
        // Recorro el resumen con foreach: $clau es 'total', 'disponibles'... y $valor su dato.
        // Así no escribo cada línea a mano y si añado una clave nueva sale sola.
        foreach ($resum as $clau => $valor) {
            echo '<li><strong>' . htmlspecialchars((string) $clau) . ':</strong> '
                . htmlspecialchars((string) $valor) . '</li>';
        }
        ?>
    </ul>
</main>
</body>
</html>