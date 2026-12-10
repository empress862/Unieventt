<?php

$host = 'YOUR_HOST';
$username = 'YOUR_USERNAME';
$password = 'YOUR_PASSWORD';
$database = 'YOUR_DATABASE';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>