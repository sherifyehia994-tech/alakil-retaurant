<?php

$sql="CREATE TABLE IF NOT EXISTS posSettings (
    id INT PRIMARY KEY AUTO_INCREMENT,

    companyId INT NOT NULL,

    requireOpenShift BOOLEAN NOT NULL DEFAULT 1,

    autoPrintReceipt BOOLEAN NOT NULL DEFAULT 1,

    allowSuspendOrder BOOLEAN NOT NULL DEFAULT 1,

    allowCancelOrder BOOLEAN NOT NULL DEFAULT 1,

    requireReasonForCancel BOOLEAN NOT NULL DEFAULT 1,

    allowSplitPayment BOOLEAN NOT NULL DEFAULT 1,

    allowCreditSales BOOLEAN NOT NULL DEFAULT 0,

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