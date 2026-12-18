<?php

$sql = "CREATE TABLE IF NOT EXISTS userBranches(
id int PRIMARY KEY AUTO_INCREMENT,
branch_id int NOT NULL,
user_id int NOT NULL,
FOREIGN KEY(branch_id) REFERENCES branches(id),
FOREIGN KEY(user_id) REFERENCES users(id),
UNIQUE(branch_id,user_id)
)";

$db=new Db();

$db->conn->exec($sql);