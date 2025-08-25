<?php
$host = "localhost"; // Host name (could be "localhost" or an IP address)
$username = "root"; // Database username
$password = ""; // Database password
$dbname = "medinova"; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
