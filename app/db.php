<?php 
$host = 'mysql';
$user = 'root';
$pass = 'root';
$dbname = 'crud_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error){
    die("Database connection failed" .$conn->connect_error);
}

?>