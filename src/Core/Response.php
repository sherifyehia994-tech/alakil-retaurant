<?php

namespace Api\Restaurant\Core;

class Response{
    static public function json($data,$statusCode=200){

        http_response_code($statusCode);
        $json=json_encode($data);

        if($json == false){
            echo $json=json_encode([
                "error"=>"Data could not be encoded to JSON"
            ]);
            http_response_code(500);
        }

        echo $json;
        exit;

    }


 public static function showResponse($Messagestatus,$statusCode=200,$message=null,$data=null,){

    $returnData=[
        "status"=>$Messagestatus,
    ];



    if($message != null && $data == null){
        // $AllowMessage["message"]=$message;
        $returnData["message"]=$message;
    }else{
        $returnData["data"]=$data;
    }

    Response::json($returnData,$statusCode);

    }




}






