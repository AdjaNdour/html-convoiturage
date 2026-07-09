<?php

$action = $_GET['action'];

switch ($action) {
    case 'dashboard':
        dashboard();
        break;
    
    default:
        break;
}

function dashboard() {
    require_once(dirname(__DIR__) .'/views/conducteur/liste/dashboard.php');
}
