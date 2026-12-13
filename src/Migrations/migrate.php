<?php
require_once __DIR__ . '/./connection/database.php';
$dir = __DIR__ . '/migrations';
$files=glob($dir . "/*.php");
sort($files);
foreach($files as $file){
    require $file;
}