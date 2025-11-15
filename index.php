<?php

require_once './storage/config.php';

$route = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

if ($route === '') {
    $route = 'home';
}

switch ($route) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'members':
        include 'pages/members.php';
        break;
    default:
        echo "Page introuvable.";
        break;
}
