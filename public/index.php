<?php
require __DIR__ . '/../vendor/autoload.php';
use Api\Restaurant\Core\Router;
use Api\Restaurant\Helpers\Helpers;
use Api\Restaurant\Core\HttpHeaders;
// use Api\Restaurant\Core\Db;
date_default_timezone_set('africa/cairo');
require __DIR__ ."/../src/Migrations/migrate.php";

HttpHeaders::setDefault();
HttpHeaders::preflight();


$accept=$_SERVER['HTTP_ACCEPT'] ?? '';

if(str_contains($accept,"application/json")){
    header("Content-Type:application/json;charset=utf-8");
}else{
    header('Content-Type: text/html; charset=utf-8');
}

(new Router);




