<?php
$sql="CREATE TABLE IF NOT EXISTS salesSettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    allowDelivery BOOLEAN NOT NULL DEFAULT 1,
    allowTakeaway BOOLEAN NOT NULL DEFAULT 1,

    requireCustomer BOOLEAN NOT NULL DEFAULT 0,

    allowOrderDiscount BOOLEAN NOT NULL DEFAULT 1,
    maxDiscountPercent DECIMAL(5,2) DEFAULT 0,

    minimumOrderAmount DECIMAL(12,2) DEFAULT 0,

    allowPriceOverride BOOLEAN NOT NULL DEFAULT 0,

    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE(companyId),

    FOREIGN KEY (companyId)
        REFERENCES applicationSetting(id),

    CHECK (maxDiscountPercent >= 0 AND maxDiscountPercent <= 100),
    CHECK (minimumOrderAmount >= 0)

) ENGINE=InnoDB
";

$db=new Db();

$db->conn->exec($sql);