<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$controller = $_GET['controller'];

require_once(__DIR__ . '/routes/router.php');


// switch ($controller) {
//     case 'authentification':
//         require_once(__DIR__ . '/controllers/authentification.controller.php');
//         break;
//     case 'trajet':
//         require_once(__DIR__ . '/controllers/trajet.controller.php');
//         break;
//     case 'reservation':
//         require_once(__DIR__ . '/controllers/reservation.controller.php');
//         break;
//     case 'conducteur':
//         require_once(__DIR__ . '/controllers/conducteur.controller.php');
//         break;
//     case 'voiture':
//         require_once(__DIR__ . '/controllers/voiture.controller.php');
//         break;
//     default:
//         echo "Controller introuvable";
//         break;
// }