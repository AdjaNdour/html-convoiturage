<?php

require_once(dirname(__DIR__) . '/models/voiture.model.php');
require_once(dirname(__DIR__) . '/services/validator.php');


$action = $_GET['action'] ?? '';

switch ($action) {

    case 'afficherFormulaireVoiture':
        afficherFormulaireVoiture();
        break;

    case 'creerVoiture':
        creerVoiture();
        break;

    default:
        echo "Action introuvable";
        break;
}

function afficherFormulaireVoiture(){
    require_once(dirname(__DIR__) . '/views/voiture/form-voiture.php');
}

function creerVoiture(){
    $errors = [];
    $marque = $_POST['marque'] ?? '';
    $modele = $_POST['modele'] ?? '';
    $couleur = $_POST['couleur'] ?? '';
    $immatriculation = $_POST['immatriculation'] ?? '';
    $places = $_POST['places'] ?? '';

        required('marque',$marque,$errors);
        required('modele',$modele,$errors);
        required('couleur',$couleur,$errors);
        required('immatriculation',$immatriculation,$errors);
        required('places',$places,$errors);

    if (empty($errors)) {

        $newVoiture = [
            'id' => countVoiture() + 1,
            'marque' => $marque,
            'modele' => $modele,
            'couleur' => $couleur,
            'immatriculation' => $immatriculation,
            'places' => (int)$places,
            'status' => 'disponible'
        ];
        ajouterVoiture($newVoiture);
        header("Location: index.php?controller=conducteur&action=dashboard");
        exit;
    }
    afficherFormulaireVoiture();
}