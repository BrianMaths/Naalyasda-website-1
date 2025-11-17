<?php
$servername = "127.0.0.1";
$username = "root";
$password = "Tibamwenda410";
$dbname = "naalya_sda_church";
$port = 3306;
$connection = new mysqli($servername, $username, $password, $dbname, $port);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>

