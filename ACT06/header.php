<?php
// Cada pàgina defineix $titolPagina abans d'incloure aquesta capçalera.
// El valor per defecte evita avisos si alguna pàgina se n'oblida.
if (!isset($titolPagina)) {
    $titolPagina = 'Inici';
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($titolPagina) ?> · <?= htmlspecialchars(BOTIGA_NOM) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(FULL_ESTILS) ?>">
</head>
<body>
<!-- Capçalera comuna: el nom i el lema es llegeixen de config.php. -->
<header>
    <h1><?= htmlspecialchars(BOTIGA_NOM) ?></h1>
    <p><?= htmlspecialchars(BOTIGA_LEMA) ?></p>
</header>
<!-- La pàgina inclosa escriu el seu contingut dins d'aquest <main>. -->
<main>
