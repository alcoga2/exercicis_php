<?php
declare(strict_types=1);

/*
 * APARTADO 3 - return no es echo
 * Idea clave (la más importante de la actividad):
 * - echo  -> escribe el valor en pantalla y ya no puedo hacer nada más con él.
 * - return -> DEVUELVE el valor a quien llamó a la función, y esa persona
 *             decide qué hacer: mostrarlo, sumarlo, compararlo, pasarlo a otra función...
 * Regla: una función calcula y devuelve. Reservo echo para las funciones
 * que solo pintan HTML.
 */

/**
 * Calcula el precio con IVA y lo ESCRIBE por pantalla (versión echo).
 *
 * @param float $base Precio sin IVA
 * @return void No devuelve nada, por eso no se puede reutilizar el resultado
 */
function preuAmbIvaEcho(float $base): void
{
    echo $base * 1.21; // se escribe y se acabó
}

/**
 * Calcula el precio con IVA (21 %) y lo DEVUELVE (versión return).
 *
 * @param float $base Precio sin IVA
 * @return float Precio con IVA
 */
function preuAmbIva(float $base): float
{
    return $base * 1.21; // el valor es de quien llama
}

/**
 * Da formato catalán a un precio: dos decimales y la palabra EUR.
 *
 * @param float $preu Precio a formatear
 * @return string Texto del tipo "1.234,50 EUR"
 */
function formatPreu(float $preu): string
{
    return number_format($preu, 2, ',', '.') . ' EUR'; // el punto concatena textos
}

// ---- Datos para el ejercicio 2 ----
$preus = [79.90, 29.95, 129.00];

// Sumo el resultado de preuAmbIva() de cada precio.
// Esto solo es posible porque la función DEVUELVE el valor.
$total = 0.0;
foreach ($preus as $preu) {
    $total += preuAmbIva($preu);
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 3 · return no és echo</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 3 · return no és echo</h2>

    <h3>Exercici 1 · Les tres funcions</h3>
    <p>Amb echo: <?php preuAmbIvaEcho(100.0); ?></p>
    <p>Amb return: <?php echo preuAmbIva(100.0); ?></p>
    <p>Amb return + format: <?php echo formatPreu(preuAmbIva(100.0)); ?></p>

    <h3>Exercici 2 · Treballar amb el valor retornat</h3>
    <p>Preus base: <?php echo implode(', ', $preus); ?></p>

    <!-- El total pasa por formatPreu() antes de mostrarse -->
    <p class="resultat">Total amb IVA: <strong><?php echo formatPreu($total); ?></strong></p>

    <!-- Todo en una línea: max() elige el mayor, preuAmbIva() le suma el IVA
         y formatPreu() lo formatea. Cada función recibe lo que devuelve la anterior. -->
    <p class="resultat">Preu més car amb IVA:
        <strong><?php echo formatPreu(preuAmbIva(max($preus))); ?></strong></p>

    <?php
    /*
     * Intento de hacer lo mismo con preuAmbIvaEcho() (lo dejo comentado porque falla):
     *
     *     echo formatPreu(preuAmbIvaEcho(max($preus)));
     *
     * NO SE PUEDE porque preuAmbIvaEcho() no devuelve nada (es void): ya ha
     * escrito el número en pantalla y lo que le llega a formatPreu() es null,
     * no un float. Con strict_types daría TypeError. Tampoco podría sumarlo
     * en el foreach ni compararlo. Con echo el valor "se pierde" al escribirse;
     * con return me lo quedo y lo uso como quiera.
     */
    ?>
</main>
</body>
</html>