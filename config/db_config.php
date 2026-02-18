<?php
$host = "localhost";
$user = "jobbaskets";
$pass = "jobbaskets123";
$dbname = "jobbaskets";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}