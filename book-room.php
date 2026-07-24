<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id'])){

    header("location:../login.php");
    exit();

}



if(!isset($_GET['id'])){

    header("location:rooms.php");
    exit();

}


$room_id=$_GET['id'];

$user_id=$_SESSION['user_id'];



// Get room details

$query=mysqli_query($conn,

"SELECT * FROM rooms WHERE id='$room_id'"

);


$room=mysqli_fetch_assoc($query);



if(isset($_POST['book'])){


$check_in=$_POST['check_in'];

$check_out=$_POST['check_out'];

$guests=$_POST['guests'];



$sql="INSERT INTO bookings

(user_id,room_id,check_in,check_out,guests,status)

VALUES

('$user_id',
'$room_id',
'$check_in',
'$check_out',
'$guests',
'Pending')";



if(mysqli_query($conn,$sql)){


header("location:bookings.php");


exit();


}


}



?>


<!DOCTYPE html>

<html>


<head>


<title>
Book Room
</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="booking-page">



<!-- Navigation -->

<div class="navbar">


<div class="logo">

🏨 Luxury Stay

</div>


<div>


<a href="dashboard.php">
Dashboard
</a>


<a href="rooms.php">
Rooms
</a>


<a href="bookings.php">
Bookings
</a>


<a href="profile.php">
Profile
</a>


</div>


</div>







<div class="booking-wrapper">





<!-- Room Card -->


<div class="booking-room-card">


<img src="../uploads/<?php echo $room['image']; ?>">



<h2>

<?php echo $room['room_name']; ?>

</h2>



<p>

<?php echo $room['room_type']; ?>

</p>




<h1>

$

<?php echo $room['price']; ?>


<span>
/ Night
</span>

</h1>



<div class="features">


<p>
🛏 Comfortable Bed
</p>


<p>
📶 Free WiFi
</p>


<p>
❄ Air Conditioning
</p>


<p>
🏊 Swimming Pool
</p>


</div>


</div>








<!-- Booking Form -->


<div class="booking-form-card">



<h1>

Complete Your Booking

</h1>



<form method="POST">



<label>

Check-in Date

</label>


<input

type="date"

name="check_in"

required>




<label>

Check-out Date

</label>


<input

type="date"

name="check_out"

required>




<label>

Number of Guests

</label>


<select name="guests">


<option>
1
</option>


<option>
2
</option>


<option>
3
</option>


<option>
4
</option>


<option>
5
</option>


</select>



<div class="price-box">


Total:

$

<?php echo $room['price']; ?>


/ Night


</div>



<button name="book">

Confirm Booking

</button>



</form>



</div>



</div>






<footer>

© 2026 Luxury Stay Hotel

</footer>



</body>

</html>