<?php
// config.php
$host = "localhost";
$user = "root";       // change if needed
$pass = "";           // change if needed
$dbname = "ecommerce";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
