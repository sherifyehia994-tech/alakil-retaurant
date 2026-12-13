<?php
require __DIR__ . '/../vendor/autoload.php';
use Api\Restaurant\Core\Router;
use Api\Restaurant\Helpers\Helpers;
require __DIR__ ."/../src/Migrations/migrate.php";


(new Router);
