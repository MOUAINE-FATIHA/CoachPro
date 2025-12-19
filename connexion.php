<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ressport_db";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed");
}
?>
