<?php
$servername = "sql100.infinityfree.com";
$username = "if0_39808955";
$password = "8UhlfMzTh91j";
$dbname = "if0_39808955_cafe_ordering1"; 
$port = 3306; 


$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
