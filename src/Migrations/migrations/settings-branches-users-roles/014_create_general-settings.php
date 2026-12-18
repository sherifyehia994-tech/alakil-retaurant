<?php

$sql="CREATE TABLE IF NOT EXISTS generalSettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    defaultCurrency VARCHAR(10) NOT NULL DEFAULT 'EGP',

    language VARCHAR(10) NOT NULL DEFAULT 'ar',

    timezone VARCHAR(50) NOT NULL DEFAULT 'Africa/Cairo',

    dateFormat VARCHAR(30) NOT NULL DEFAULT 'd/m/Y',

    decimalPlaces TINYINT NOT NULL DEFAULT 2,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id),

    CHECK (decimalPlaces BETWEEN 0 AND 4)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
";

$db=new Db();

$db->conn->exec($sql);