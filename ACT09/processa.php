<?php
// Carrega la configuració i les funcions una sola vegada abans de processar dades.
require_once 'config.php';
require_once 'funcions.php';

// Si s'obre aquesta pàgina sense enviar el formulari, mostra una resposta completa.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $titolPagina = 'Accés directe';
    require 'header.php';
    echo '<h2>Aquí no s’hi arriba directament</h2>';
    echo '<p><a href="' . htmlspecialchars(PAG_FORMULARI) . '">Anar al formulari</a></p>';
    require 'footer.php';
    exit;
}

// Recull els camps de text amb camp(); les caselles es tracten amb isset().
$usuari = [
    'nom'        => camp('nom'),
    'cognoms'    => camp('cognoms'),
    'naixement'  => camp('naixement'),
    'telefon'    => camp('telefon'),
    'correu'     => camp('correu'),
    'usuari'     => camp('usuari'),
    'carrer'     => camp('carrer'),
    'poblacio'   => camp('poblacio'),
    'cp'         => camp('cp'),
    'tipus'      => camp('tipus'),
    'origen'     => camp('origen'),
    'butlleti'   => isset($_POST['butlleti']) ? 'Si' : 'No',
    'condicions' => isset($_POST['condicions']) ? 'Si' : 'No',
];

// Les contrasenyes es validen però no es guarden al resum per no exposar-les.
$clau = $_POST['clau'] ?? '';
$clau2 = $_POST['clau2'] ?? '';

// Cada problema detectat s'afegeix a aquesta llista per mostrar-los junts.
$errors = [];

// El nom i els cognoms són obligatoris.
if ($usuari['nom'] === '') {
    $errors[] = 'El nom és obligatori.';
}
if ($usuari['cognoms'] === '') {
    $errors[] = 'Els cognoms són obligatoris.';
}

// El correu ha d'estar informat i tenir un format reconegut per PHP.
if ($usuari['correu'] === '') {
    $errors[] = 'El correu és obligatori.';
} elseif (filter_var($usuari['correu'], FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'El correu no té un format vàlid.';
}

// Comprova les longituds amb els mateixos valors que es mostren al formulari.
if (strlen($usuari['usuari']) < MIN_USUARI) {
    $errors[] = 'El nom d’usuari ha de tenir com a mínim ' . MIN_USUARI . ' caràcters.';
}

// Les contrasenyes han de tenir la llargada mínima i coincidir exactament.
if (strlen($clau) < MIN_CLAU) {
    $errors[] = 'La contrasenya ha de tenir com a mínim ' . MIN_CLAU . ' caràcters.';
}

if ($clau !== $clau2) {
    $errors[] = 'Les dues contrasenyes no coincideixen.';
}

// El codi postal és opcional, però si s'informa ha de tenir cinc xifres.
if ($usuari['cp'] !== '' && !preg_match('/^[0-9]{5}$/', $usuari['cp'])) {
    $errors[] = 'El codi postal ha de tenir exactament 5 xifres.';
}

// Només s'accepten els valors que existeixen com a opcions del desplegable.
if (!in_array($usuari['tipus'], ['gamer', 'professional', 'centre'], true)) {
    $errors[] = 'Has de triar un tipus de client.';
}

// La casella de condicions ha d'haver arribat amb el formulari.
if (!isset($_POST['condicions'])) {
    $errors[] = 'Has d’acceptar les condicions del servei.';
}

// Desa les dades només quan totes les validacions han acabat sense errors.
if (count($errors) === 0 && !desaClient($usuari)) {
    $errors[] = 'No s\'han pogut desar les dades.';
}

// El títol s'ha de decidir abans d'incloure la capçalera perquè va a l'etiqueta title.
$titolPagina = count($errors) > 0
    ? 'No s’ha creat el compte'
    : 'Compte creat';
require 'header.php';
?>
    <?php if (count($errors) > 0): ?>
        <!-- Si hi ha errors, els presenta en una llista i permet tornar al formulari. -->
        <div class="resultat">
            <h2 class="errors">No s’ha pogut crear el compte</h2>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="<?= htmlspecialchars(PAG_FORMULARI) ?>">Torna al formulari</a></p>
        </div>
    <?php else: ?>
        <!-- Si no hi ha errors, mostra el resum sense incloure les contrasenyes. -->
        <div class="resultat">
            <h2>Benvingut/da, <?= htmlspecialchars($usuari['nom']) ?>!</h2>
            <p>El teu compte s’ha creat correctament. Et contactarem a
                <strong><?= htmlspecialchars($usuari['correu']) ?></strong>.</p>

            <!-- etiqueta() tradueix cada clau interna a un nom fàcil de llegir. -->
            <table>
                <?php foreach ($usuari as $clauCamp => $valor): ?>
                    <tr>
                        <th><?= htmlspecialchars(etiqueta($clauCamp)) ?></th>
                        <td><?= htmlspecialchars($valor) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p>Camps sense omplir: <?= campsBuits($usuari) ?></p>
            <p><a class="tornar" href="gracies.php">Continuar</a></p>
        </div>
    <?php endif; ?>
<?php
// Tanca la pàgina compartida tant en el cas d'èxit com en el cas d'error.
require 'footer.php';
