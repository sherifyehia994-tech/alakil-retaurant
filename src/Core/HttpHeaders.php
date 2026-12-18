<?php

namespace Api\Restaurant\Core;

class HttpHeaders{

    public static function setDefault(){
        header("Access-Control-Allow-Origin:*");
        header("Content-Type:application/json;charset=UTF-8");
        header("Access-Control-Allow-Methods:GET, POST, PUT, PATCH, DELETE, OPTIONS ");
        header("Access-Control-Allow-Credentials:true");
        header('Access-Control-Allow-Headers:Authorization,Content-Type,X-Requested-With');
    }


    public static function preflight(){
        if($_SERVER['REQUEST_METHOD'] == "OPTIONS"){
            http_response_code(200);
            exit;
        }
    }

}