<?php
declare(strict_types=1);

/*
 * APARTADO 4 - Valores por defecto
 * Idea clave: un parámetro puede tener un valor por defecto.
 * - Si quien llama NO lo pasa -> se usa el valor por defecto.
 * - Si lo pasa -> manda el suyo.
 * Los parámetros con valor por defecto van SIEMPRE al final.
 */

/**
 * Calcula el precio con IVA. El tipo de IVA es opcional (21 % por defecto).
 *
 * @param float $base Precio sin IVA
 * @param float $iva  Tipo de IVA en tanto por uno (0.21 = 21 %)
 * @return float Precio con IVA redondeado a 2 decimales
 */
function preuAmbIva(float $base, float $iva = 0.21): float
{
    // 1 + 0.21 = 1.21 -> multiplicar por 1.21 es sumar el 21 %
    return round($base * (1 + $iva), 2);
}

/**
 * Aplica un descuento porcentual a un precio (10 % por defecto).
 *
 * @param float $preu        Precio original
 * @param int   $percentatge Porcentaje de descuento (10 = 10 %)
 * @return float Precio ya descontado, con 2 decimales
 */
function aplicaDescompte(float $preu, int $percentatge = 10): float
{
    // Descuento del 25 % -> pago el 75 % -> multiplico por (1 - 25/100)
    return round($preu * (1 - $percentatge / 100), 2);
}

/**
 * Devuelve un mensaje de bienvenida con saludo personalizable.
 *
 * @param string $nom        Nombre de la persona
 * @param string $salutacio  Saludo (por defecto 'Hola')
 * @return string Mensaje, por ejemplo "Hola, Anna!"
 */
function benvinguda(string $nom, string $salutacio = 'Hola'): string
{
    return "$salutacio, $nom!";
}

/*
 * Prueba con el parámetro opcional PRIMERO (comentada para no generar avisos en el log):
 *
 *     function benvinguda(string $salutacio = 'Hola', string $nom): string { ... }
 *
 * PHP avisa con un Deprecated del estilo (el texto exacto depende de la versión):
 *   "Optional parameter $salutacio declared before required parameter $nom
 *    is implicitly treated as a required parameter"
 * PORQUÉ: si el opcional va primero, al llamar benvinguda('Anna') PHP no sabría
 * si 'Anna' es el saludo o el nombre. Por eso los opcionales van siempre al final.
 * (Copia aquí el aviso exacto de TU log si lo pruebas.)
 * Ya lo he dejado bien: la función de arriba tiene $salutacio al final.
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Apartat 4 · Valors per defecte</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
<main>
    <h2>Apartat 4 · Valors per defecte</h2>

    <h3>Exercici 1 · preuAmbIva() amb IVA opcional</h3>
    <ul>
        <!-- Sin segundo argumento -> usa 0.21 -->
        <li>100 € amb IVA per defecte (21 %): <?php echo preuAmbIva(100.0); ?> €</li>
        <!-- Con segundo argumento -> usa el que paso yo -->
        <li>100 € amb IVA del 10 %: <?php echo preuAmbIva(100.0, 0.10); ?> €</li>
        <li>100 € amb IVA del 4 %: <?php echo preuAmbIva(100.0, 0.04); ?> €</li>
    </ul>

    <h3>Exercici 2 · aplicaDescompte()</h3>
    <ul>
        <li>80 € amb el descompte per defecte (10 %): <?php echo aplicaDescompte(80.0); ?> €</li>
        <li>80 € amb un descompte del 25 %: <?php echo aplicaDescompte(80.0, 25); ?> €</li>
    </ul>

    <h3>Exercici 3 · benvinguda()</h3>
    <p><?php echo benvinguda('Anna'); ?></p>
    <p><?php echo benvinguda('Marc', 'Bon dia'); ?></p>
</main>
</body>
</html>