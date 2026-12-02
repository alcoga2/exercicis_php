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
