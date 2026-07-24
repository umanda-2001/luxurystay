<?php

include "../config/database.php";


$id=$_GET['id'];

$status=$_GET['status'];



$sql="UPDATE bookings SET 

booking_status='$status'

WHERE id=$id";



if(mysqli_query($conn,$sql)){


header("location:bookings.php");


}


?>