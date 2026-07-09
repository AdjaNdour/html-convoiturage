    <?php

$action = $_GET['action'];

switch ($action) {
    case 'listerTrajets':
        listerTrajets();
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

function listerTrajets() {
    require_once(dirname(__DIR__) .'/views/trajet/liste-trajets.php');
}

function afficherFormulaireTrajet() {
    require_once(dirname(__DIR__) . '/views/trajet/form-trajet.php');
}

function creerTrajet() {
    header("Location: index.php?controller=trajet&action=listerTrajets");
    exit;
}
function demarrerTrajet() {
    header('Location: index.php?controller=trajet&action=listerTrajets');
}
function terminerTrajet() {
    header('Location: index.php?controller=trajet&action=listerTrajets');
}