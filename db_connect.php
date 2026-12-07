<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_carpool";
$port = 3306;

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Database connected successfully!";
}

?>
