<?php
namespace Api\Restaurant\Helpers;

// use Api\Restaurant\config\database


class Helpers{


    public static function config(string $path){

     if(!str_contains($path,".")){
        return "it must to the path contains on point between fileName and Key ";
     };

     $path=explode('.',$path);

     $fileName=$path[0];
     $keyName=$path[1];

     $fileName = __DIR__ . "/../../config/".$fileName . ".php";

     if(!file_exists($fileName)){
        return "The File is Not Found";
     }

     $fileName  = require $fileName;

     return $fileName[$keyName];
      
    }
}