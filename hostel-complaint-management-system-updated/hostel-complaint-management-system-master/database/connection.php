<?php
$servername = "localhost";   
$username   = "root";
$password   = "";
$database   = "dbms";

$db = mysqli_connect($servername, $username, $password, $database);

if (!$db) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
