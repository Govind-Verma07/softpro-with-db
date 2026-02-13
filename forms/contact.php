<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// correct path
include("../config.php");

$msg = "";

if(isset($_POST['name'])){

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_form (name, email, subject, message)
VALUES ('$name', '$email', '$subject', '$message')";

if(mysqli_query($conn, $sql)){

$msg = "<span style='color:green;'>Successfully Submitted</span>";

}
else{

$msg = "<span style='color:red;'>Failed to submit</span>";

}

}

echo $msg;

?>
