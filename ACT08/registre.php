<?php
// Les constants es carreguen abans de crear el títol o mostrar la pàgina.
require_once 'config.php';
$titolPagina = 'Crea el teu compte';
// header.php obre l'estructura HTML; footer.php la tancarà al final.
require 'header.php';
?>
    <form action="processa.php" method="post">
        <h2>Crea el teu compte</h2>

        <!-- Dades personals bàsiques de la persona que es registra. -->
        <fieldset>
            <legend>Dades personals</legend>

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom">

            <label for="cognoms">Cognoms</label>
            <input type="text" id="cognoms" name="cognoms">

            <label for="naixement">Data de naixement</label>
            <input type="date" id="naixement" name="naixement">

            <label for="telefon">Telèfon</label>
            <input type="tel" id="telefon" name="telefon">
        </fieldset>

        <!-- Les longituds mínimes es mostren des de les constants de config.php. -->
        <fieldset>
            <legend>Dades del compte</legend>

            <label for="correu">Correu electrònic</label>
            <input type="email" id="correu" name="correu">

            <label for="usuari">Nom d'usuari (mínim <?= MIN_USUARI ?> caràcters)</label>
            <input type="text" id="usuari" name="usuari">

            <label for="clau">Contrasenya (mínim <?= MIN_CLAU ?> caràcters)</label>
            <input type="password" id="clau" name="clau">

            <label for="clau2">Repeteix la contrasenya</label>
            <input type="password" id="clau2" name="clau2">
        </fieldset>

        <!-- L'adreça és opcional, però el codi postal es valida si s'omple. -->
        <fieldset>
            <legend>Adreça</legend>

            <label for="carrer">Carrer i número</label>
            <input type="text" id="carrer" name="carrer">

            <label for="poblacio">Població</label>
            <input type="text" id="poblacio" name="poblacio">

            <label for="cp">Codi postal</label>
            <input type="text" id="cp" name="cp">
        </fieldset>

        <!-- Els radio comparteixen el nom perquè només es pugui triar un origen. -->
        <fieldset>
            <legend>Preferències</legend>

            <label for="tipus">Tipus de client</label>
            <select id="tipus" name="tipus">
                <option value="">-- Tria una opció --</option>
                <option value="gamer">Gamer</option>
                <option value="professional">Professional</option>
                <option value="centre">Centre educatiu</option>
            </select>

            <p class="grup">Com ens has conegut?</p>
            <!-- Les caselles no marcades no s'envien al servidor. -->
            <label class="linia">
                <input type="radio" name="origen" value="xarxes"> Xarxes socials
            </label>
            <label class="linia">
                <input type="radio" name="origen" value="amics"> Un amic o amiga
            </label>
            <label class="linia">
                <input type="radio" name="origen" value="cercador"> Cercador d'internet
            </label>

            <label class="linia">
                <input type="checkbox" name="butlleti" value="si"> Vull rebre ofertes
            </label>
            <label class="linia">
                <input type="checkbox" name="condicions" value="si"> Accepto les condicions
            </label>
        </fieldset>

        <button type="submit">Crear el compte</button>
    </form>
<?php
// Inclou el tancament de main/body/html i el peu comú de la botiga.
require 'footer.php';
