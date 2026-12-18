<?php

$sql="CREATE TABLE IF NOT EXISTS inventorySettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    allowNegativeStock BOOLEAN NOT NULL DEFAULT 0,

    costingMethod VARCHAR(30) NOT NULL DEFAULT 'WEIGHTED_AVERAGE',

    enableLowStockAlert BOOLEAN NOT NULL DEFAULT 1,

    requireStockAdjustmentReason BOOLEAN NOT NULL DEFAULT 1,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id),

    CHECK (costingMethod IN ('FIFO', 'WEIGHTED_AVERAGE'))

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
";

$db=new Db();

$db->conn->exec($sql);