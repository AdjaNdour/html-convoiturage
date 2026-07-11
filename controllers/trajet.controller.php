<?php

require_once(dirname(__DIR__)."/models/trajet.model.php");
require_once(dirname(__DIR__)."/services/validator.php");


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

function creerTrajet(){
    $errors = [];
    $depart = $_POST['villeDepart'] ?? '';
    $arrive = $_POST['villeArrive'] ?? '';
    $date = $_POST['date'] ?? '';
    $heure = $_POST['heure'] ?? '';
    required('villeDepart', $depart, $errors);
    required('villeArrive', $arrive, $errors);
    required('date', $date, $errors);
    required('heure', $heure, $errors);
    
    if (empty($errors)) {
        $newTrajet = [
            'id' => countTrajet() + 1,
            'villeDepart' => $depart,
            'villeArrive' => $arrive,
            'date' => $date,
            'heure' => $heure,
            'idVoiture' => 1
        ];

        ajouterTrajet($newTrajet);
        header("Location: index.php?controller=conducteur&action=dashboard");
        exit;
    }
    afficherFormulaireTrajet();
 }

function demarrerTrajet() {
    header('Location: index.php?controller=trajet&action=listerTrajets');
}
function terminerTrajet() {
    header('Location: index.php?controller=trajet&action=listerTrajets');
}