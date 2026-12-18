<?php

$sql="CREATE TABLE IF NOT EXISTS taxSettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    isTaxRegistered BOOLEAN NOT NULL DEFAULT 0,

    defaultPricesIncludeTax BOOLEAN NOT NULL DEFAULT 0,

    enableSalesTax BOOLEAN NOT NULL DEFAULT 0,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
";

$db=new Db();
$db->conn->exec($sql);