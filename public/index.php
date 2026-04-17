<?php
// Entry point for the application
require_once '../config/config.php';
require_once '../lib/Router.php';

$router = new Router();
$router->run();
?>