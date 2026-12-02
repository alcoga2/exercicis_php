<?php
declare(strict_types=1);

/*
 * REPTE FINAL - El catálogo de BitBazar
 * Toda la página está hecha con funciones que se llaman entre sí:
 *
 *   pintaGraella() -> pintaTargeta() -> formatPreu()
 *                                    -> preuAmbIva()
 *                                    -> estatEstoc()
 *
 * Así, si quiero cambiar el formato del precio o el IVA, lo cambio en UN solo
 * sitio y se nota en toda la página. Ninguna función repite código de otra.
 */

// Catálogo (el mismo del apartado 7)
$productes = [
    ['nom' => 'Teclat mecanic RGB',   'categoria' => 'teclats',   'preu' => 79.90,  'estoc' => 4],
    ['nom' => 'Ratoli vertical',      'categoria' => 'ratolins',  'preu' => 29.95,  'estoc' => 7],
    ['nom' => 'Monitor 27" QHD',      'categoria' => 'monitors',  'preu' => 289.00, 'estoc' => 0],
    ['nom' => 'Auriculars ANC',       'categoria' => 'audio',     'preu' => 129.00, 'estoc' => 2],
    ['nom' => 'Hub USB-C 7 en 1',     'categoria' => 'accessoris','preu' => 34.90,  'estoc' => 20],
    ['nom' => 'Suport per a portatil','categoria' => 'accessoris','preu' => 24.50,  'estoc' => 0],
];

// ====================== FUNCIONES DE CÁLCULO (devuelven valores) ======================

/**
 * Calcula el precio con IVA. El tipo de IVA es opcional (21 % por defecto).
 *
 * @param float $base Precio sin IVA
 * @param float $iva  Tipo de IVA en tanto por uno
 * @return float Precio con IVA redondeado a 2 decimales
 */
function preuAmbIva(float $base, float $iva = 0.21): float
{
    return round($base * (1 + $iva), 2);
}

/**
 * Formatea un precio al estilo catalán: 1.234,50 EUR.
 *
 * @param float $preu Precio a formatear
 * @return string Precio formateado con la palabra EUR
 */
function formatPreu(float $preu): string
{
    return number_format($preu, 2, ',', '.') . ' EUR';
}

/**
 * Indica el estado del stock de un producto.
 *
 * @param int $estoc Unidades disponibles
 * @return string 'Esgotat' (0), 'Últimes unitats' (3 o menos) o 'Disponible'
 */
function estatEstoc(int $estoc): string
{
    if ($estoc === 0) {
        return 'Esgotat';
    }
    if ($estoc <= 3) {
        return 'Últimes unitats';
    }
    return 'Disponible';
}

/**
 * Traduce el texto de estado a una clase CSS (sin acentos ni espacios).
 *
 * @param string $estat Texto devuelto por estatEstoc()
 * @return string Nombre de clase CSS
 */
function classeEstat(string $estat): string
{
    $classes = [
        'Esgotat'         => 'esgotat',
        'Últimes unitats' => 'ultimes',
        'Disponible'      => 'disponible',
    ];
    return $classes[$estat] ?? 'disponible'; // si no lo conozco, uso 'disponible'
}

/**
 * Devuelve los productos de una categoría. Con 'totes' devuelve el catálogo entero.
 *
 * @param array  $productes Lista de productos
 * @param string $categoria Categoría a filtrar, o 'totes' para todas
 * @return array Productos que cumplen el filtro (vacío si la categoría no existe)
 */
function filtraCategoria(array $productes, string $categoria): array
{
    if ($categoria === 'totes') {
        return $productes;
    }
    $res = [];
    foreach ($productes as $item) {
        if ($item['categoria'] === $categoria) {
            $res[] = $item;
        }
    }
    return $res;
}

/**
 * Crea un resumen del catálogo.
 *
 * @param array $productes Lista de productos
 * @return array Claves: total, disponibles, esgotats y valor_estoc (precio x unidades)
 */
function resumCataleg(array $productes): array
{
    $disponibles = 0;
    $valor = 0.0;
    // Un solo recorrido calcula los disponibles y el valor del stock a la vez
    foreach ($productes as $item) {
        if ($item['estoc'] > 0) {
            $disponibles++;
        }
        $valor += $item['preu'] * $item['estoc'];
    }
    $total = count($productes);

    return [
        'total'       => $total,
        'disponibles' => $disponibles,
        'esgotats'    => $total - $disponibles,  // los que no están disponibles
        'valor_estoc' => round($valor, 2),
    ];
}

// ====================== FUNCIONES QUE PINTAN HTML (void) ======================

/**
 * Escribe el HTML de la tarjeta de un producto.
 *
 * @param array $producte Producto con claves nom, categoria, preu y estoc
 * @return void
 */
function pintaTargeta(array $producte): void
{
    // Preparo todos los datos llamando a las demás funciones
    $nom       = htmlspecialchars($producte['nom']);        // evita romper el HTML con comillas (Monitor 27")
    $categoria = htmlspecialchars($producte['categoria']);
    $preu      = formatPreu(preuAmbIva($producte['preu'])); // IVA primero, formato después
    $estat     = estatEstoc($producte['estoc']);
    $classe    = classeEstat($estat);

    // <<<HTML ... HTML; es un "heredoc": un bloque de texto donde las variables se sustituyen
    echo <<<HTML
    <article class="targeta $classe">
        <p class="categoria">$categoria</p>
        <h3>$nom</h3>
        <p class="preu">$preu <small>(IVA inclòs)</small></p>
        <p class="estat">$estat</p>
    </article>
    HTML;
}

/**
 * Escribe la graella con una tarjeta por cada producto.
 * Si no hay productos, muestra un mensaje en lugar de una graella vacía.
 *
 * @param array $productes Lista de productos a mostrar
 * @return void
 */
function pintaGraella(array $productes): void
{
    if (count($productes) === 0) {
        echo '<p class="avis">No hi ha cap producte en aquesta categoria.</p>';
        return; // salgo de la función: no hay nada más que pintar
    }

    echo '<div class="graella">';
    foreach ($productes as $producte) {
        pintaTargeta($producte); // una tarjeta por producto
    }
    echo '</div>';
}

/**
 * Escribe la cabecera de la tienda.
 *
 * @return void
 */
function capcalera(): void
{
    echo '<header><h1>BitBazar</h1><p class="subtitol">Catàleg de productes</p></header>';
}

/**
 * Escribe el pie de página con el año actual.
 *
 * @return void
 */
function peu(): void
{
    echo '<footer><p>BitBazar &copy; ' . date('Y') . '</p></footer>';
}

// Etiquetas legibles para las claves del resumen
$etiquetes = [
    'total'       => 'Productes totals',
    'disponibles' => 'Productes disponibles',
    'esgotats'    => 'Productes esgotats',
    'valor_estoc' => 'Valor de l\'estoc',
];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Repte · El catàleg de BitBazar</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>

<?php capcalera(); ?>

<main>
    <!-- 1. Resumen del catálogo, recorrido con foreach -->
    <h2>Resum del catàleg</h2>
    <ul class="resum">
        <?php foreach (resumCataleg($productes) as $clau => $valor): ?>
            <li>
                <strong><?php echo $etiquetes[$clau]; ?>:</strong>
                <?php
                // El valor del stock es dinero -> lo paso por formatPreu(); el resto son números
                echo $clau === 'valor_estoc' ? formatPreu($valor) : $valor;
                ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- 2. Graella con todos los productos -->
    <h2>Tots els productes</h2>
    <?php pintaGraella(filtraCategoria($productes, 'totes')); ?>

    <!-- 3. Graella con una sola categoría -->
    <h2>Categoria: accessoris</h2>
    <?php pintaGraella(filtraCategoria($productes, 'accessoris')); ?>

    <!-- 4. Categoría que no existe: sale el mensaje, no una graella vacía ni un error -->
    <h2>Categoria: jocs</h2>
    <?php pintaGraella(filtraCategoria($productes, 'jocs')); ?>
</main>

<?php peu(); ?>

</body>
</html>