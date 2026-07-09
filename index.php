<?php

$controller = $_GET['controller'];
// var_dump($controller);
// die;
switch ($controller) {
    case 'authentification':
        require_once(__DIR__ . '/controllers/authentification.controller.php');
        break;
    case 'trajet':
        require_once(__DIR__ . '/controllers/trajet.controller.php');
        break;
    case 'reservation':
        require_once(__DIR__ . '/controllers/reservation.controller.php');
        break;
    case 'conducteur':
        require_once(__DIR__ . '/controllers/conducteur.controller.php');
        break;
    default:
        echo "Controller introuvable";
        break;
}