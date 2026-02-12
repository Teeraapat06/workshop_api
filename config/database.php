<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "workshop_local";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    die("CONNECT FAIL: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
