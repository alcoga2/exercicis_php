<?php
// Aquesta pàgina reutilitza la mateixa configuració, capçalera i peu.
require_once 'config.php';
$titolPagina = 'Gràcies';
require 'header.php';
?>
    <h2>Gràcies per registrar-te</h2>
    <!-- El missatge reutilitza les dades comunes de la botiga. -->
    <div class="ok">
        <p>El teu compte de <?= htmlspecialchars(BOTIGA_NOM) ?> ja està actiu.
           Si tens cap problema, escriu-nos a <?= htmlspecialchars(BOTIGA_CORREU) ?>.</p>
    </div>
    <p><a class="tornar" href="<?= htmlspecialchars(PAG_FORMULARI) ?>">Registrar un altre compte</a></p>
<?php
// L'enllaç permet iniciar un altre registre i el peu tanca l'HTML.
require 'footer.php';
