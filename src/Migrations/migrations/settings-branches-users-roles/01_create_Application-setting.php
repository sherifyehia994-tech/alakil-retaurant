<?php

$sql = "CREATE TABLE IF NOT EXISTS applicationSetting(
id int PRIMARY KEY AUTO_INCREMENT,
companyCode varchar(30) NOT NULL UNIQUE,
legalName VARCHAR(200)  NULL,
displayName VARCHAR(200) NOT NULL,
commercialRegistrationNo VARCHAR(100),
taxRegistrationNo VARCHAR(100),
logoUrl VARCHAR(500) NULL,
email VARCHAR(150) NULL,
phone VARCHAR(30),
website VARCHAR(200),
isActive BOOLEAN DEFAULT 1,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innoDB";


$db=new Db();
$db->conn->exec($sql);