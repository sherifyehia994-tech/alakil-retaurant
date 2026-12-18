<?php
$sql="CREATE TABLE IF NOT EXISTS deliverySettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    branchId INT NOT NULL,

    isDeliveryEnabled BOOLEAN NOT NULL DEFAULT 1,

    defaultDeliveryFee DECIMAL(12,2) NOT NULL DEFAULT 0,

    freeDeliveryEnabled BOOLEAN NOT NULL DEFAULT 0,

    freeDeliveryMinimumAmount DECIMAL(12,2) NOT NULL DEFAULT 0,

    estimatedDeliveryMinutes INT NOT NULL DEFAULT 45,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(branchId),

    FOREIGN KEY (branchId)
        REFERENCES branches(id),

    CHECK (defaultDeliveryFee >= 0),
    CHECK (freeDeliveryMinimumAmount >= 0),
    CHECK (estimatedDeliveryMinutes > 0)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
";

$db=new Db();

$db->conn->exec($sql);