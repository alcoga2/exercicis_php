<?php
/**
 * Configuració general del projecte.
 * Aquest fitxer només declara constants i no genera sortida.
 */
const BOTIGA_NOM = 'VAVASHOP';
const BOTIGA_LEMA = 'Material informàtic per a tothom';
const BOTIGA_CORREU = 'info@vavashop.cat';

// Nombre mínim de caràcters acceptat per a cada dada del compte.
const MIN_USUARI = 4;
const MIN_CLAU = 6;

// Rutes compartides per no haver de repetir-les per les pàgines.
const FULL_ESTILS = 'estils.css';
const PAG_FORMULARI = 'registre.php';

// Fitxers on es desen els clients registrats.
const CARPETA_DADES = 'dades';
const FITXER_CSV = 'dades/clients.csv';
const FITXER_JSON = 'dades/clients.json';

/* Format actiu: 'csv' o 'json'. */
const FORMAT_DADES = 'json';

// Comptes de prova per a l'activitat. Canvia les claus per contrasenyes teves.
const USUARIS = [
    'aina' => [
        'nom'  => 'Aina Puig',
        'hash' => '$2y$10$BM5/dH9ePL.hVsB/A43FoukY9P1oCPeSu0HxzutNhQucuojlPQqwO',
    ],
    'marc' => [
        'nom'  => 'Marc Soler',
        'hash' => '$2y$10$RzveRiGDX/8jnQOEtocnxuSGMVGPefOhb2WDr23oDqoNg5gMxyaxW',
    ],
];
