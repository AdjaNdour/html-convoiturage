<?php

$action = $_GET['action'];

switch ($action) {
    case 'connexion':
        connexion();
        break;
    default:
        break;
}

function connexion(){
    require_once(dirname(__DIR__) .'/views/conducteur/form/connexion.php');
}