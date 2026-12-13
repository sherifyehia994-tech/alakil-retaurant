<?php

namespace Api\Restaurant\Core;

class Router{


private $className;
private $methodName;

 public function __construct()
 {
    $this->url();
    $this->run();
 }


 public function url(){
    $path=$_SERVER['REQUEST_URI'];
    $startPath="/AlAkil-restaurant/public/";
    $path=str_replace($startPath,'',$path);
    $explodePath=explode('/',$path);
    $this->className = $explodePath[0] ?? "Home";
    $this->methodName =$explodePath[1] ?? "index";
 }

 public function run(){
    $defaultController="Api\Restaurant\Controllers\Home";
    $defaultMethod = "index";

    $currentControllerClass="Api\\Restaurant\\Controllers\\" .  $this->className;

    if(!class_exists($currentControllerClass)){
        $currentControllerClass = $defaultController;
        $this->methodName = "index";
    }

    $controller=new $currentControllerClass;
    if(!is_callable([$controller,$this->methodName])){
        $controller = new $defaultController;
        $this->methodName = $defaultMethod;
    }


        call_user_func_array([$controller,$this->methodName],[]);
 }

}
