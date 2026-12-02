<?php
declare(strict_types=1);

/*
 * APARTADO 5 - Los tipos y strict_types
 * Idea clave: los tipos de los parámetros y del retorno son una PROMESA:
 * la función dice qué espera recibir y qué devolverá.
 * Con declare(strict_types=1) en la primera línea, PHP hace cumplir esa promesa
 * y avisa (TypeError) si alguien la rompe. Sin strict_types, PHP convertiría
 * los datos por su cuenta sin avisar.
 * OJO: cuenta el declare del fichero que HACE la llamada, no el del que
 * tiene escrita la función.
 */

/**
 * Calcula el área de un rectángulo.
 *
 * @param float $base   Base del rectángulo
 * @param float $altura Altura del rectángulo
 * @return float Área (base x altura)
 */
function area(float $base, float $altura): float
{
    return $base * $altura;
}

/**
 * Indica si un producto está agotado.
 *
 * @param int $unitats Unidades en stock
 * @return bool true si no queda ninguna, false en caso contrario
 */
function esgotat(int $unitats): bool
{
    return $unitats === 0;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 5 · Els tipus i strict_types</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 5 · Els tipus i strict_types</h2>

    <h3>Crides correctes</h3>
    <ul>
        <!-- Con decimales: float donde se espera float -->
        <li>area(3.5, 4.2) = <?php echo area(3.5, 4.2); ?></li>
        <!-- Con enteros: PHP permite pasar un int donde se espera float
             (no se pierde información, así que lo acepta incluso con strict_types) -->
        <li>area(3, 4) = <?php echo area(3, 4); ?></li>
        <li>esgotat(0) = <?php echo esgotat(0) ? 'true' : 'false'; ?></li>
        <li>esgotat(5) = <?php echo esgotat(5) ? 'true' : 'false'; ?></li>
    </ul>

    <h3>Crida amb text: area('3', 4.0)</h3>
    <?php
    // try/catch: intento ejecutar el código y, si salta un TypeError,
    // lo "cazo" y muestro el mensaje en vez de que la página se detenga.
    try {
        echo area('3', 4.0);   // '3' es un string: con strict_types es un error
    } catch (TypeError $e) {
        echo '<p class="error">Error de tipus: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    /*
     * ERROR EXACTO que da (el mensaje completo lo verás en la página; la parte importante es):
     *   area(): Argument #1 ($base) must be of type float, string given
     * Con "called in ... on line N" al final con la ruta y línea de TU fichero.
     */
    ?>

    <h3>Arreglat convertint el text amb (float)</h3>
    <?php
    // (float) '3' convierte el texto a número de forma EXPLÍCITA: la conversión la
    // hago yo y se ve en el código. Ahora sí funciona.
    echo '<p>area((float) \'3\', 4.0) = ' . area((float) '3', 4.0) . '</p>';

    /*
     * ¿POR QUÉ ES MEJOR QUE PHP AVISE EN VEZ DE CONVERTIR POR SU CUENTA?
     * Porque las conversiones automáticas esconden errores. Si por error le paso
     * a area() un texto como 'abc' o un dato que viene de un formulario mal
     * escrito, PHP podría convertirlo a 0 o a otro valor sin decir nada y el
     * programa daría resultados incorrectos sin que yo me entere. Con strict_types
     * el fallo salta en el momento y en el lugar exacto donde se comete, y si
     * quiero convertir lo hago yo a propósito con (float), a la vista de todos.
     */
    ?>
</main>
</body>
</html>