<?php

$servername = "sql113.infinityfree.com";
$username = "if0_41147686";
$password = "Govind1234Verma";
$dbname = "if0_41147686_contactdb";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
