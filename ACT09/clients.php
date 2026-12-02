<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

$clients = llegeixClients();
$titolPagina = 'Clients registrats';
require 'header.php';
?>
<h2>Clients registrats</h2>

<?php if (count($clients) === 0): ?>
    <p>Encara no hi ha cap client registrat.</p>
    <p><a href="registre.php">Anar al formulari</a></p>
<?php else: ?>
    <p>Hi ha <?= count($clients) ?> clients registrats.</p>
    <table>
        <tr>
            <?php foreach (array_keys($clients[0]) as $camp): ?>
                <th><?= htmlspecialchars(etiqueta((string) $camp)) ?></th>
            <?php endforeach; ?>
        </tr>
        <?php foreach ($clients as $client): ?>
            <tr>
                <?php foreach ($client as $valor): ?>
                    <td><?= htmlspecialchars((string) $valor) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require 'footer.php'; ?>
