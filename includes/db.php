<?php 
require_once 'config.php';

// Connecting to the database using the variables defined in config.php
$conn = new mysqli($mysql_host, $mysql_user, $mysql_password, $mysql_name);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
