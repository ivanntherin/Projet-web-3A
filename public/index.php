<?php

define('ROOT_PATH', dirname(__DIR__));
define('LOG_PATH', ROOT_PATH . '/logs'); 

require_once ROOT_PATH . '/vendor/autoload.php';

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$scriptName = str_replace('\\', '/', $scriptName);

$baseUrl = ($scriptName === '/') ? '' : $scriptName;
define('BASE_URL', $baseUrl);

use App\Core\SessionManager;
SessionManager::getInstance();

$router = require_once ROOT_PATH . '/app/routes.php';
$router->resolve();