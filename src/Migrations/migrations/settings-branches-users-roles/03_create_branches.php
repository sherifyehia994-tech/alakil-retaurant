<?php

$sql="CREATE TABLE IF NOT EXISTS branches(
id int PRIMARY KEY AUTO_INCREMENT,
companyId int NOT NULL,
code VARCHAR(30) NOT NULL,
name VARCHAR(150) NOT NULL,
phone VARCHAR(30) NULL,
address VARCHAR(500) NULL,
isMain Boolean DEFAULT 0,
isActive BOOLEAN DEFAULT 1,

FOREIGN KEY(companyId) REFERENCES applicationSetting(id) ,

created_at TIMESTAMP DEFAULT current_timestamp,
updated_at TIMESTAMP DEFAULT current_timestamp 
ON UPDATE CURRENT_TIMESTAMP
) ENGINE InnoDB";

$db=new Db();
$db->conn->exec($sql);