<?php
require_once '../app/core/Router.php';
require_once '../app/core/Database.php';

$router = new Router();
$router->dispatch();
