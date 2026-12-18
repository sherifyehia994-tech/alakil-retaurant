<?php
$sql = "CREATE TABLE IF NOT EXISTS productionSettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    productionMode VARCHAR(30) NOT NULL DEFAULT 'ON_DEMAND',

    autoDeductIngredients BOOLEAN NOT NULL DEFAULT 1,

    allowProductionWithoutStock BOOLEAN NOT NULL DEFAULT 0,

    requireProductionConfirmation BOOLEAN NOT NULL DEFAULT 0,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id),

    CHECK (productionMode IN (
        'ON_DEMAND',
        'BATCH',
        'PRE_PRODUCTION'
    ))

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4";

$db=new Db();

$db->conn->exec($sql);