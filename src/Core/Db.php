<?php
namespace Api\Restaurant\Core;

use Api\Restaurant\Models\abstracts\DbAbstract;
use Api\Restaurant\Helpers\Helpers;
use Exception;
use PDO;
use PDOException;
use RuntimeException;

class Db extends DbAbstract{

public function __construct($tableName)
{
    $this->tableName = $tableName;
    $this->connection();
}

private function connection(){
 try{
   $this->hostName = Helpers::config("database.hostName");
    $this->dbName = Helpers::config("database.dbName");
    $this->userName= Helpers::config("database.userName");
    $this->password= Helpers::config("database.password");

    $this->conn = new PDO("mysql:host={$this->hostName};dbname={$this->dbName};charset=utf8mb4",$this->userName,$this->password);
    $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    
    return $this->conn;
 }catch(PDOException $e){

//  echo "Not Db Connection " . $e->getMessage();
     throw new RuntimeException(
                "Database connection failed.",
                0,
                $e
            );

 }
} 



// private $hostName;
// private $dbName;

// private static $instance = null;



// Create
public function insert($columns){
    if(!is_array($columns)){
        echo "dataType is not Valid";
        return;
    }


        $placeHolder='';
        $column='';    

        

        foreach($columns as $col=>$val){
            $column.= $col . ",";
            $placeHolder.= ":" . $col . ',';
            $this->bindings[":".$col]=$val;
        }

        $columns =rtrim($column,',');
        $place=rtrim($placeHolder,',');


        $this->sql="INSERT INTO $this->tableName($columns) VALUES($place)";

        return $this;


}


// Read
public function select($columns="*"){
    $this->sql="SELECT $columns FROM $this->tableName";
    return $this;
}
public function get(){
    $stmt=$this->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function first(){
    $stmt=$this->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// Where 

public function where($column, $operator, $value, $boolean = 'AND')
{
    $placeholder = ":w_" . count($this->bindings);

    if (!str_contains($this->sql, 'WHERE')) {
        $this->sql .= " WHERE $column $operator $placeholder";
    } else {
        $this->sql .= " $boolean $column $operator $placeholder";
    }

    $this->bindings[$placeholder] = $value;

    return $this;
}


public function orWhere($column, $operator, $value)
{
    return $this->where($column, $operator, $value, 'OR');
}


public function whereIn($column, $values, $boolean = 'AND')
{
    if(!is_array($values)) return $this;

    $placeholders = [];

    foreach($values as $value){
        $ph = ":w_" . count($this->bindings);
        $placeholders[] = $ph;
        $this->bindings[$ph] = $value;
    }

    $list = implode(',', $placeholders);

    if (!str_contains($this->sql, 'WHERE')) {
        $this->sql .= " WHERE $column IN ($list)";
    } else {
        $this->sql .= " $boolean $column IN ($list)";
    }

    return $this;
}

public function whereLike($column,$value,$boolean='AND')
{
    $placeholder=":w_".count($this->bindings);

    if (!str_contains($this->sql,'WHERE')){
        $this->sql.=" WHERE $column LIKE $placeholder";
    }else{
        $this->sql.=" $boolean $column LIKE $placeholder";
    }

    $this->bindings[$placeholder]=$value;

    return $this;
}

/*
Use
simple
$db->where("age",">",18)->execute();
multi
$db->where("age",">",18)
   ->where("status","=","active")
   ->execute();
or   
$db->where("role","=","admin")
   ->orWhere("role","=","manager")
   ->execute();
in

$db->whereIn("id",[1,2,3,4])->execute();

Search
$db->whereLike("username","%sherif%")->execute();
*/

public function join($table, $first, $operator, $second, $type = "INNER")
{
    $this->sql .= " $type JOIN $table ON $first $operator $second";
    return $this;
}

/*
use 
$db->join("orders","users.id","=","orders.user_id");
*/

public function update($columns)
{
    if(!is_array($columns)){
        echo "dataType is not Valid";
        return;
    }

    $set = '';

    foreach($columns as $col => $val){
        $placeholder = ":upd_" . $col;
        $set .= "$col = $placeholder,";
        $this->bindings[$placeholder] = $val;
    }

    $set = rtrim($set,',');

    $this->sql = "UPDATE $this->tableName SET $set";

    return $this;
}

/*
use 
$db->update([
    "username" => "sherif",
    "age" => 30
])->where("id","=",1)->execute();
*/

public function delete()
{
    $this->sql = "DELETE FROM $this->tableName";
    return $this;
}

/*
use
$db->delete()
   ->where("id","=",5)
   ->execute();
*/


public function count($column = '*')
{
    $this->sql = "SELECT COUNT($column) as aggregate FROM $this->tableName";
    $stmt = $this->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['aggregate'];
}

public function orderBy($column,$direction="ASC"){
    $this->sql.=" ORDER BY $column $direction";
    return $this;
}
public function limit($limit){
    $this->sql.=" LIMIT $limit";
    return $this;
}
public function offset($offset){
    $this->sql.=" OFFSET $offset";
    return $this;
}
public function paginate($page = 1, $perPage = 10)
{
    $offset = ($page - 1) * $perPage;

    $this->sql .= " LIMIT $perPage OFFSET $offset";

    return $this;
}


/*
use 
$db->select("*")
   ->paginate(2,10)
   ->get();
*/


public function groupBy($column)
{
    $this->sql .= " GROUP BY $column";
    return $this;
}

// !!! Transaction
public function begin()
{
    return $this->conn->beginTransaction();
}

public function commit()
{
    return $this->conn->commit();
}

public function rollback()
{
    return $this->conn->rollBack();
}

/*
use 
$db->begin();

try{

$db->insert([
"name"=>"sherif"
])->execute();

$db->insert([
"name"=>"ahmed"
])->execute();

$db->commit();

}catch(Exception $e){

$db->rollback();

}

*/



public function execute($returnId=false){
    $stmt=$this->conn->prepare($this->sql);
    $stmt->execute($this->bindings ?? []);

    $this->sql='';
    $this->bindings=[];


    if($returnId){
        return $this->conn->lastInsertId();
    }

    return $stmt;

}

// public static function table($tableName){
//     if(self::$instance === null){
//         self::$instance = new self($tableName);
//     }

//     self::$instance->tableName = $tableName;

//     return self::$instance;
// }

public static function table($tableName){
    return new self($tableName);
}



}