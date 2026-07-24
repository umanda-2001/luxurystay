<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hotel_booking_db";

$conn = mysqli_connect("localhost",
    "root",
    "",
    "hotel_booking_db",
    4306);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>