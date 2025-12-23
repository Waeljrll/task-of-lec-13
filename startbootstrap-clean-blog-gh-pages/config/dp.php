<?php

$server = "localhost";
$userName = "root";
$password = "";

$database = "blog_app";


try {
    $conn = mysqli_connect($server, $userName, $password, $database);
    if (!$conn) {
        header("location: ./views/maintanance.php");
        exit();
    }



} catch (\Exception $ex) {
    header("location: ./views/maintanance.php");
    exit();
}


