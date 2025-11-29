<?php
// testdb.php - quick DB connectivity test
// make sure this file is saved in: C:\xampp\htdocs\<your-project-folder>\testdb.php

include 'conn.php';

if ($conn) {
    echo "DB OK";
} else {
    echo "DB FAIL: " . mysqli_connect_error();
}
?>
