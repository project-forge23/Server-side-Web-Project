
<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "studentlift";


$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $database
);


if (!$conn) {
    die("Database connection failed.");
}

?>
