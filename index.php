<?php

$controller = $_GET['controller'];

switch ($controller) {
    case 'athentification':
        require_once(__DIR__ . '/controllers/athentification.controller.php');
        break;
    case 'trajet':
        require_once(__DIR__ . '/controllers/trajet.controller.php');
        break;
    case 'reservation':
        require_once(__DIR__ . '/controllers/reservation.controller.php');
        break;    
    case 'voiture':
        require_once(__DIR__ . '/controllers/voiture.controller.php');
        break;
    default:
        break;
}