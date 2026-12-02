<?php

$hostname = "localhost";
$username = "ecpi_user";
$password = "Password1";
$dbname = "sdc310_wk4pa";

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
