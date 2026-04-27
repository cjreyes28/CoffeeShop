<?php

$server = 'localhost';
$username = 'root';  
$password = '';      
$dbname = 'coffeeshop'; 

$connection = new mysqli($server, $username, $password, $dbname);

//check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

?>