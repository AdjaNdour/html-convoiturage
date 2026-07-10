<?php

$action = $_GET['action'];

switch ($action) {
    case 'connexion':
        connexion();
        break;
    case 'inscription':
        inscription();
        break;
    case 'deconnexion':
        deconnexion();
        break;
    default:
        echo "Action authentification introuvable";
        break;
}

function connexion(){
    require_once(dirname(__DIR__) .'/views/authentification/connexion.php');
}

function deconnexion(){
    require_once(dirname(__DIR__) .'/views/authentification/connexion.php');
}

function inscription(){
    require_once(dirname(__DIR__) .'/views/authentification/inscription.php');
}
