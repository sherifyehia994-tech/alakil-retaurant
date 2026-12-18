<?php

namespace Api\Restaurant\Services;
use Api\Restaurant\Core\Db;
use Api\Restaurant\Core\Response;

class ApplicationSetting{
    
    private  static $db;


    public static function init(){
        self::$db=Db::table('applicationSetting');
    }

   
    public static function upsert(array $data){
        
        self::init();

        $existingCompany=self::$db->select("*")->where("companyCode","=",$data["companyCode"])->first();

        if($existingCompany){
            $updateData=$data;
            unset($updateData["companyCode"]);
            self::$db->update($updateData)->where("companyCode","=",$data["companyCode"])->execute();
            return [
                "action"=>"updated"
            ];
        }
        $result =  self::$db->insert($data)->execute(true);
         return [
            "action"=>"created",
            "id"=>$result
         ];
    }

    public static function getAll(){
        self::init();
        $data=self::$db->select("*")->first();
        
       Response::showResponse(true,200,null,$data);

    }
}