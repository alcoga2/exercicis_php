<?php
declare(strict_types=1);

/*
 * APARTADO 6 - El ámbito de las variables
 * Idea clave:
 * - Una variable creada FUERA de una función no entra sola dentro de ella.
 * - Una variable creada DENTRO de una función muere cuando la función acaba.
 * - La puerta de entrada de una función son los parámetros y la de salida el return.
 * - Excepción: una variable "static" recuerda su valor entre llamadas.
 * No uso la palabra clave "global": hace que la función dependa de cosas
 * que no se ven en la llamada.
 */

// Variable global (creada fuera de cualquier función)
$botiga = 'BitBazar';

/**
 * VERSIÓN MALA: intenta usar $botiga sin recibirla. Este warning es A POSTA.
 *
 * @return string Mensaje (saldrá incompleto porque $botiga no existe aquí dentro)
 */
function mostraMalament(): string
{
    return 'Som a ' . $botiga; // aquí $botiga NO existe: es otra variable distinta
}
/*
 * WARNING que aparece en el log de errores (pega aquí el EXACTO de tu log;
 * en PHP 8 tiene esta forma):
 *   Warning: Undefined variable $botiga in .../apartat6.php on line 25
 * (En PHP 7 diría "Notice: Undefined variable: botiga".)
 * Explicación: dentro de la función, $botiga es una variable nueva y vacía.
 * La $botiga de fuera no se ve, así que PHP avisa y trata el valor como null.
 */

/**
 * VERSIÓN BUENA: el nombre entra por un parámetro.
 *
 * @param string $nom Nombre de la tienda
 * @return string Mensaje completo
 */
function mostraBe(string $nom): string
{
    return "Som a $nom";
}

/**
 * Contador con variable local normal: se reinicia en cada llamada.
 *
 * @return int Siempre 1
 */
function comptaLocal(): int
{
    $n = 0;   // se crea a 0 en cada llamada
    $n++;
    return $n;
}

/**
 * Contador con variable static: recuerda su valor entre llamadas.
 *
 * @return int 1 la primera vez, 2 la segunda, 3 la tercera...
 */
function comptaStatic(): int
{
    static $n = 0;   // se inicializa a 0 SOLO la primera vez
    $n++;
    return $n;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 6 · L'àmbit de les variables</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 6 · L'àmbit de les variables</h2>

    <h3>Exercici 1 · Global contra paràmetre</h3>
    <!-- Esta línea genera el warning a propósito (apartado 6) -->
    <p>Versió dolenta: «<?php echo mostraMalament(); ?>» (la funció no veu $botiga)</p>
    <!-- Aquí paso $botiga como argumento y funciona -->
    <p>Versió bona: «<?php echo mostraBe($botiga); ?>»</p>

    <h3>Exercici 2 · Local contra static</h3>
    <p>comptaLocal() tres cops:
        <?php echo comptaLocal(), ', ', comptaLocal(), ', ', comptaLocal(); ?></p>
    <p>comptaStatic() tres cops:
        <?php echo comptaStatic(), ', ', comptaStatic(), ', ', comptaStatic(); ?></p>

    <?php
    /*
     * DIFERENCIA ENTRE LAS DOS SALIDAS:
     * - comptaLocal() da 1, 1, 1: $n es local, nace a 0 en cada llamada, sube a 1
     *   y muere al acabar la función. La siguiente llamada empieza de cero.
     * - comptaStatic() da 1, 2, 3: con static, $n se inicializa solo la primera vez
     *   y conserva su valor entre llamadas, así que va sumando.
     */
    ?>
</main>
</body>
</html>