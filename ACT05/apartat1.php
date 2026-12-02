<?php
declare(strict_types=1);


/**
 * Muestra la cabecera de la tienda: nombre y subtítulo.
 *
 * @return void Solo escribe por pantalla, no devuelve nada
 */
function capcalera(): void
{
    // echo escribe directamente el HTML en la página
    echo '<header>';
    echo '<h1>BitBazar</h1>';
    echo '<p class="subtitol">Material informàtic per a tothom</p>';
    echo '</header>';
}

/**
 * Muestra el pie de página con el nombre de la tienda y el año actual.
 *
 * @return void Solo escribe por pantalla
 */
function peu(): void
{
    // date('Y') devuelve el año actual (por ejemplo 2026).
    // Lo guardo en una variable local para meterlo dentro del texto.
    $any = date('Y');
    echo "<footer><p>BitBazar &copy; $any</p></footer>";
}

/**
 * Función que declaro pero NO llamo nunca (parte del ejercicio).
 *
 * @return void
 */
function funcioSenseCridar(): void
{
    echo '<p>Aquest text no es veurà mai.</p>';
}
/*
 * EXPLICACIÓN: funcioSenseCridar() no hace nada visible porque declarar una
 * función solo le enseña a PHP que existe. El código de dentro únicamente se
 * ejecuta cuando alguien la llama con funcioSenseCridar();
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 1 · La primera funció</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>

<?php capcalera(); // una sola llamada al principio de la página ?>

<main>
    <h2>Apartat 1 · La primera funció</h2>
    <p>Aquesta pàgina té una capçalera i, més avall, tres peus de pàgina iguals.</p>
    <p>Mira el codi font amb Ctrl+U: el &lt;footer&gt; apareix tres vegades,
       però al codi PHP només està escrit una.</p>
</main>

<?php
// Tres llamadas seguidas: escribo la función una vez y la uso tres veces
peu();
peu();
peu();
?>

</body>
</html>
