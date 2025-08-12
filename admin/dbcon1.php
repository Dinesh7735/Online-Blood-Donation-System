<?php
$servername = "localhost";
$username = "root";
$password = "";
 $database="blood_donation_system";

// // Create connection
$conn = mysqli_connect($servername, $username, $password,$database);
// Check connection
if ($conn->connect_error) 
{
    die("Connection failed: " . $conn->connect_error);
}
?>