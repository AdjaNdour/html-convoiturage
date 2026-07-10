<?php

define('ENV', 'development');

$config = [
    'development' => [
        'db' => [
            'serverHost' => 'localhost',
        ],
        'production' => [
            'serverHost' => 'http://convoiturage.com:8080',
        ],
    ]
];

$currentConfig = $config[ENV];
$serverHost = $currentConfig['serverHost'];
require_once(dirname(__DIR__) .'/routes/router.php');