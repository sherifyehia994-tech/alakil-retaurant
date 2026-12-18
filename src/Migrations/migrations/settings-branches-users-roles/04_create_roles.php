<?php


$sql="CREATE TABLE IF NOT EXISTS roles(
id int PRIMARY KEY,
name VARCHAR(50)
)";

$db=new Db();
$db->conn->exec($sql);