<?php

namespace Api\Restaurant\Models\abstracts;
abstract class DbAbstract{
     protected   $hostName;
     protected  $dbName;
     protected  $userName;
     protected  $password;
     protected  $tableName;
     protected  $sql;
     protected  $conn;
     protected $bindings=[];

    // abstract public function connection();
    // abstract public function insert($columns);
    // abstract public function select($columns);
    // abstract public function first();
    // abstract public function get();
    // abstract public function where($column, $operator, $value, $boolean = 'AND');
    // abstract public function orWhere($column, $operator, $value);
    // abstract public function whereIn($column, $values, $boolean = 'AND');
    // abstract public function whereLike($column,$value,$boolean='AND');
    // abstract public function update($columns);
    // abstract public function delete();
    // abstract public function orderBy($column,$direction="ASC"); 
    // abstract public function  limit($limit);
    // abstract public function offset($offset);
    // abstract public function paginate($page = 1, $perPage = 10);
    // abstract public function join($table, $first, $operator, $second, $type = "INNER");
    // abstract public function execute($returnId);
    // abstract public static function table($tableName);
}