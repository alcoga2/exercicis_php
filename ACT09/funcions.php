<?php
/**
 * Recull i neteja un camp de text enviat pel formulari.
 *
 * @param string $camp Nom del camp del formulari
 * @param string $defecte Valor que es retorna si el camp no ha arribat
 * @return string Valor del camp sense espais als extrems
 */
function camp(string $camp, string $defecte = ''): string
{
    // ?? aplica el valor per defecte si el formulari no ha enviat aquest camp.
    // trim() elimina els espais del principi i del final del text.
    return trim($_POST[$camp] ?? $defecte);
}

/**
 * Converteix la clau de les dades en una etiqueta llegible.
 *
 * @param string $clau Clau associativa del camp
 * @return string Etiqueta que es mostra al resum
 */
function etiqueta(string $clau): string
{
    // Relaciona els noms interns de l'array amb textos pensats per a l'usuari.
    $noms = [
        'nom'        => 'Nom',
        'cognoms'    => 'Cognoms',
        'naixement'  => 'Data de naixement',
        'telefon'    => 'Telèfon',
        'correu'     => 'Correu electrònic',
        'usuari'     => 'Nom d\'usuari',
        'carrer'     => 'Carrer i número',
        'poblacio'   => 'Població',
        'cp'         => 'Codi postal',
        'tipus'      => 'Tipus de client',
        'origen'     => 'Com ens has conegut',
        'butlleti'   => 'Rebre ofertes',
        'condicions' => 'Condicions acceptades',
    ];

    // Si apareix una clau nova, retorna-la amb la primera lletra en majúscula.
    return $noms[$clau] ?? ucfirst($clau);
}

/**
 * Compta els camps que han quedat buits.
 *
 * @param array $dades Dades del formulari que es volen revisar
 * @return int Nombre de valors buits
 */
function campsBuits(array $dades): int
{
    $total = 0;
    // Recorre els valors i suma un cada vegada que en troba un de buit.
    foreach ($dades as $valor) {
        if ($valor === '') {
            $total++;
        }
    }
    return $total; // Retorna el recompte perquè la pàgina decideixi com mostrar-lo.
}

/** Comprova les credencials i retorna les dades públiques de l'usuari. */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    return USUARIS[$usuari];
}

/** Desa un client afegint una fila al fitxer CSV. */
function desaClientCsv(array $client): bool
{
    if (!is_dir(CARPETA_DADES) && !mkdir(CARPETA_DADES, 0777, true) && !is_dir(CARPETA_DADES)) {
        return false;
    }

    $esNou = !file_exists(FITXER_CSV);
    $fitxer = fopen(FITXER_CSV, 'a');
    if ($fitxer === false) {
        return false;
    }

    if ($esNou) {
        fputcsv($fitxer, array_keys($client));
    }
    $resultat = fputcsv($fitxer, array_values($client)) !== false;
    fclose($fitxer);
    return $resultat;
}

/** Llegeix el CSV i retorna els clients com a arrays associatius. */
function llegeixClientsCsv(): array
{
    if (!file_exists(FITXER_CSV)) {
        return [];
    }
    $fitxer = fopen(FITXER_CSV, 'r');
    if ($fitxer === false) {
        return [];
    }
    $capcaleres = fgetcsv($fitxer);
    if ($capcaleres === false) {
        fclose($fitxer);
        return [];
    }

    $clients = [];
    while (($fila = fgetcsv($fitxer)) !== false) {
        if (count($fila) === count($capcaleres)) {
            $clients[] = array_combine($capcaleres, $fila);
        }
    }
    fclose($fitxer);
    return $clients;
}

/** Llegeix els clients des del fitxer JSON. */
function llegeixClientsJson(): array
{
    if (!file_exists(FITXER_JSON)) {
        return [];
    }
    $text = file_get_contents(FITXER_JSON);
    if ($text === false) {
        return [];
    }
    $clients = json_decode($text, true);
    return is_array($clients) ? $clients : [];
}

/** Desa el conjunt actual de clients en JSON. */
function desaClientJson(array $client): bool
{
    if (!is_dir(CARPETA_DADES) && !mkdir(CARPETA_DADES, 0777, true) && !is_dir(CARPETA_DADES)) {
        return false;
    }
    $clients = llegeixClientsJson();
    $clients[] = $client;
    $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return $text !== false && file_put_contents(FITXER_JSON, $text) !== false;
}

/** Desa un client amb el format seleccionat a config.php. */
function desaClient(array $client): bool
{
    return FORMAT_DADES === 'json' ? desaClientJson($client) : desaClientCsv($client);
}

/** Llegeix els clients amb el format seleccionat a config.php. */
function llegeixClients(): array
{
    return FORMAT_DADES === 'json' ? llegeixClientsJson() : llegeixClientsCsv();
}
