<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "website_db";

$db_obj = new mysqli($host, $user, $password, $database);


if ($db_obj->connect_error) {
    echo "Connection Error: " . $db_obj->connect_error;
    exit();
}


?>