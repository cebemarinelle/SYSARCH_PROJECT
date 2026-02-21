<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "uc_cs_system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>