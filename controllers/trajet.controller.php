    <?php

$action = $_GET['action'];

switch ($action) {
    case 'listerTrajet':
        listerTrajet();
        break;
    case 'creerTrajet':
        creerTrajet();
        break;
    case 'afficherFormulaireTrajet':
        afficherFormulaireTrajet();
        break;
    case 'demarrerTrajet':
        demarrerTrajet();
        break;
    case 'terminerTrajet':
        terminerTrajet();
        break;
    default:
        break;
}

function listerTrajet() {
    require_once(dirname(__DIR__) .'/views/trajet/liste/liste-trajets.php');
}

function afficherFormulaireTrajet() {
    require_once(dirname(__DIR__) . '/views/trajet/form/formulaire-trajet.php');
}

function creerTrajet() {
    header('Location: index.php?controller=trajet&action=listeTrajets');
}
function demarrerTrajet() {
    header('Location: index.php?controller=trajet&action=listeTrajets');
}
function terminerTrajet() {
    header('Location: index.php?controller=trajet&action=listeTrajets');
}