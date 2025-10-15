<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
Router::route($uri);
