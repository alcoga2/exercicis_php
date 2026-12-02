<?php
declare(strict_types=1);

/*
 * APARTADO 2 - Los parámetros
 * Idea clave: los parámetros son los datos que entran en la función.
 * Así la misma función da un resultado distinto en cada llamada.
 * - Van por orden: el 1er valor va al 1er parámetro, el 2º al 2º...
 * - Llevan tipo (string, int, float...) delante del nombre.
 * - Son variables locales: solo existen dentro de la función.
 */

/**
 * Muestra un mensaje de bienvenida con el nombre recibido.
 *
 * @param string $nom Nombre de la persona a saludar
 * @return void
 */
function saluda(string $nom): void
{
    // htmlspecialchars evita que un nombre con símbolos rompa el HTML
    $nomSegur = htmlspecialchars($nom);
    echo "<p>Benvingut/da a BitBazar, <strong>$nomSegur</strong>!</p>";
}

/**
 * Muestra la ficha de un producto.
 *
 * @param string $nom   Nombre del producto
 * @param float  $preu  Precio sin IVA
 * @param int    $estoc Unidades disponibles
 * @return void
 */
function targeta(string $nom, float $preu, int $estoc): void
{
    $nomSegur = htmlspecialchars($nom);
    // number_format(número, decimales, separador decimal, separador de miles)
    // Con ',' y '.' sale al estilo catalán: 1.234,50
    $preuFormatat = number_format($preu, 2, ',', '.');

    echo '<div class="targeta">';
    echo "<h3>$nomSegur</h3>";
    echo "<p class=\"preu\">$preuFormatat EUR</p>";
    echo "<p>$estoc unitats</p>";
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 2 · Els paràmetres</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 2 · Els paràmetres</h2>

    <h3>Exercici 1 · saluda()</h3>
    <?php
    // Misma función, tres nombres distintos -> tres resultados distintos
    saluda('Anna');
    saluda('Marc');
    saluda('Laia');
    ?>

    <h3>Exercici 2 · targeta()</h3>
    <div class="graella">
        <?php
        // Tres llamadas con tres productos. Los argumentos van EN ORDEN:
        // nombre (string), precio (float), stock (int)
        targeta('Teclat mecànic RGB', 79.90, 4);
        targeta('Ratolí vertical', 29.95, 7);
        targeta('Portàtil gaming', 1234.5, 3); // precio grande para ver el separador de miles
        ?>
    </div>

    <h3>Exercici 3 · Argumentos en el orden equivocado</h3>
    <?php
    /*
     * Prueba hecha a propósito (la dejo comentada para que la página no se rompa):
     *
     *     targeta(79.90, 'Teclat mecànic', 4);   // precio donde va el nombre
     *
     * QUÉ PASA: como el fichero tiene declare(strict_types=1), PHP lanza un
     * TypeError y la página se detiene con un error fatal parecido a:
     *   "targeta(): Argument #1 ($nom) must be of type string, float given"
     * PORQUÉ: los argumentos se asignan a los parámetros por POSICIÓN, no por
     * lo que "parece" cada dato. El 1er argumento (79.90) va al 1er parámetro
     * ($nom, que es string) y no coincide el tipo. Sin strict_types, PHP habría
     * convertido 79.90 a texto "79.9" y habría pintado una tarjeta absurda.
     *
     * Ya lo he vuelto a dejar bien: la llamada correcta es la del ejercicio 2.
     */
    ?>
    <p class="avis">Mira el comentari del codi font: explica què passa si es canvia l'ordre dels arguments.</p>
</main>
</body>
</html>