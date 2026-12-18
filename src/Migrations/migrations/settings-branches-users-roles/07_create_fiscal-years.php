<?php

$sql="CREATE TABLE IF NOT EXISTS fiscalYears(

id int primary key AUTO_INCREMENT,
companyId int not null,
code VARCHAR(20) NOT NULL,
name VARCHAR(100) NOT NULL,
startDate DATE NOT NULL,
endDate Date NOT NULL,
status BOOLEAN DEFAULT 1,
openedByUserId int NOT NULL,
closedByUserId int NOT NULL,
FOREIGN KEY(companyId) REFERENCES applicationSetting(id),
UNIQUE(companyId,code),
CHECK(endDate >= startDate),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP


)";

$db=new Db();

$db->conn->exec($sql);