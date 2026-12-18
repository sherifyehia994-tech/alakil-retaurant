<?php

$sql="CREATE TABLE IF NOT EXISTS paymentMethods (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    methodCode VARCHAR(30) NOT NULL,
    methodName VARCHAR(100) NOT NULL,

    methodType VARCHAR(30) NOT NULL,

    requiresReference BOOLEAN NOT NULL DEFAULT 0,

    isActive BOOLEAN NOT NULL DEFAULT 1,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId, methodCode),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4";

$db=new Db();
$db->conn->exec($sql);