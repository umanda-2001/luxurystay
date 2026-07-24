<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id'])){

header("location:../login.php");

exit();

}



if(!isset($_GET['booking_id'])){

header("location:bookings.php");

exit();

}



$booking_id=$_GET['booking_id'];

$user_id=$_SESSION['user_id'];



// Get booking details

$sql="

SELECT 

bookings.*,

rooms.room_name,

rooms.room_type,

rooms.price,

rooms.image,

users.name,

users.email


FROM bookings


INNER JOIN rooms

ON bookings.room_id = rooms.id


INNER JOIN users

ON bookings.user_id = users.id


WHERE bookings.id='$booking_id'

AND bookings.user_id='$user_id'


";



$result=mysqli_query($conn,$sql);


$booking=mysqli_fetch_assoc($result);



if(!$booking){

echo "Booking not found";

exit();

}




if(isset($_POST['payment'])){


$payment_method=$_POST['payment_method'];



$query="

INSERT INTO payments

(booking_id,amount,payment_method,payment_status)

VALUES

('$booking_id',
'{$booking['price']}',
'$payment_method',
'paid')

";



if(mysqli_query($conn,$query)){



mysqli_query($conn,

"

UPDATE bookings

SET booking_status='confirmed'

WHERE id='$booking_id'

"

);



header("location:bookings.php");


exit();


}


}



?>



<!DOCTYPE html>

<html>


<head>

<title>
Hotel Payment
</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="payment-page">



<div class="navbar">


<div class="logo">

🏨 Luxury Stay

</div>


<div>

<a href="dashboard.php">
Dashboard
</a>

<a href="bookings.php">
Bookings
</a>

<a href="profile.php">
Profile
</a>

</div>


</div>







<section class="payment-header">


<h1>

Complete Your Payment

</h1>


<p>

Secure booking confirmation

</p>


</section>









<div class="payment-container">





<!-- Booking Summary -->


<div class="payment-summary">



<img src="../uploads/<?php echo $booking['image']; ?>">



<h2>

<?php echo $booking['room_name']; ?>

</h2>



<p>

Room Type:

<?php echo $booking['room_type']; ?>

</p>



<p>

Check In:

<?php echo $booking['check_in']; ?>

</p>



<p>

Check Out:

<?php echo $booking['check_out']; ?>

</p>



<p>

Guests:

<?php echo $booking['guests']; ?>

</p>



<h1>

$

<?php echo $booking['price']; ?>

</h1>



</div>








<!-- Payment Form -->


<div class="payment-card">



<h2>

Payment Details

</h2>



<form method="POST">



<label>

Card Holder Name

</label>


<input

type="text"

placeholder="Enter card holder name"

required>





<label>

Card Number

</label>


<input

type="text"

placeholder="XXXX XXXX XXXX XXXX"

required>






<div class="payment-row">


<div>

<label>

Expiry

</label>


<input

type="text"

placeholder="MM/YY">

</div>



<div>

<label>

CVV

</label>


<input

type="password"

placeholder="123">

</div>


</div>







<label>

Payment Method

</label>



<select name="payment_method">


<option>

Credit Card

</option>


<option>

Debit Card

</option>


<option>

Online Banking

</option>


</select>






<button name="payment">

Confirm Payment 💳

</button>




</form>


</div>




</div>







<footer>

© 2026 Luxury Stay Hotel

</footer>



</body>

</html>