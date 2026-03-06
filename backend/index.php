<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "car_rental_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

echo "Connected Successfully";

?>