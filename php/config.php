<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "users_db";

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error){
    die("Connextion field: ". $conn->connect_error);
}


?>