<?php

use Api\Restaurant\Helpers\Helpers;

class Db{
    private $hostName;
    private $dbName;
    private $userName;
    private $password;
    public $conn;
    public function __construct()
    {
        $this->connection();
       
    }


    public function connection(){

   try{
 $this->hostName = Helpers::config("database.hostName");
    $this->dbName = Helpers::config("database.dbName");
    $this->userName = Helpers::config("database.userName");
    $this->password = Helpers::config("database.password");
        
    $this->conn=new PDO("mysql:host=$this->hostName;dbname=$this->dbName;charset=utf8mb4",$this->userName,$this->password);
    $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
   }catch(Exception $e){
    echo "Error Message ". $e->getMessage();
     }

    }
}