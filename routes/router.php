<?php

$route = [
    'conducteur' => [
        'dashboard' => 'dashboard',
    ],
    'voiture' => [
        'creerVoiture' => 'creerVoiture',
        'afficherFormulaireVoiture'=>'afficherFormulaireVoiture',
    ],
    'reservation' => [
        'reservation' => 'reservation',
    ],
    'trajet' => [
        'recherche' => 'recherche',
        'listeTrajets' => 'listeTrajets',
        'terminerTrajet' => 'terminerTrajet',
        'demarrerTrajet' => 'demarrerTrajet',
        'creerTrajet' => 'creerTrajet',
        'afficherFormulaireTrajet' => 'afficherFormulaireTrajet',
    ],
    'passager' => [
        'recherche' => 'recherche',
    ],
    'authentification' => [
        'connexion' => 'connexion',
        'inscription' => 'inscription',
        'deconnexion' => 'deconnexion',
    ],
];

$controller = $_GET['controller'];
$action = $_GET['action'];

$fonction = $route[$controller][$action];
if ($fonction) {
    require_once(dirname(__DIR__) . "/controllers/".$controller.".controller.php");
    $fonction();
} else {
    http_response_code(404);
    echo "Fonction introuvable";
}
