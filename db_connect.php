<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_carpool";
$port = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);
mysqli_set_charset($conn, 'utf8mb4');
