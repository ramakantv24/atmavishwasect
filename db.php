<?php
//connect to the database
$servername = "localhost";
$username = "atmavishwasect_manager";
$password = "website@123";
$dbname = "atmavishwasect_manager";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}   
?>