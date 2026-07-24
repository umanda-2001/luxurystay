<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("location:../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Count bookings
$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings WHERE user_id='$user_id'"));

$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings
WHERE user_id='$user_id'
AND booking_status='Pending'"));

$confirmed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings
WHERE user_id='$user_id'
AND booking_status='Confirmed'"));

$sql = "

SELECT
bookings.*,
rooms.room_name,
rooms.room_type,
rooms.price,
rooms.image

FROM bookings

INNER JOIN rooms
ON bookings.room_id=rooms.id

WHERE bookings.user_id='$user_id'

ORDER BY bookings.id DESC

";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>My Bookings</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="booking-page">

<!-- Navigation -->

<div class="navbar">

<div class="logo">
🏨 Luxury Stay
</div>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="rooms.php">Rooms</a>

<a href="bookings.php">Bookings</a>

<a href="profile.php">Profile</a>

<a href="../logout.php">Logout</a>

</div>

</div>

<!-- Hero -->

<section class="booking-header">

<div class="booking-overlay">

<h1>My Hotel Bookings</h1>

<p>
View, manage and track all your reservations in one place.
</p>

<a href="rooms.php" class="explore-btn">
Book Another Room
</a>

</div>

</section>

<!-- Statistics -->

<div class="stats-container">

<div class="stat-card">
<h2><?php echo $total['total']; ?></h2>
<p>Total Bookings</p>
</div>

<div class="stat-card">
<h2><?php echo $pending['total']; ?></h2>
<p>Pending</p>
</div>

<div class="stat-card">
<h2><?php echo $confirmed['total']; ?></h2>
<p>Confirmed</p>
</div>

</div>

<!-- Booking List -->

<div class="booking-list">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="booking-card">

<img src="../uploads/<?php echo $row['image']; ?>">

<div class="booking-info">

<h2><?php echo $row['room_name']; ?></h2>

<p><strong>Room Type:</strong> <?php echo $row['room_type']; ?></p>

<p><strong>Price:</strong> $<?php echo $row['price']; ?> / Night</p>

<p><strong>Check In:</strong> <?php echo $row['check_in']; ?></p>

<p><strong>Check Out:</strong> <?php echo $row['check_out']; ?></p>

<p><strong>Guests:</strong> <?php echo $row['guests']; ?></p>

<br>

<?php

if($row['booking_status']=="Confirmed"){

echo "<span class='confirmed'>Confirmed</span>";

}

elseif($row['booking_status']=="Pending"){

echo "<span class='pending'>Pending</span>";

}

else{

echo "<span class='cancelled'>Cancelled</span>";

}

?>

<br><br>

<a href="room-details.php?id=<?php echo $row['room_id']; ?>">

<button>View Room</button>

</a>

<a href="payment.php?booking_id=<?php echo $row['id']; ?>">

<button class="pay-btn">Pay Now</button>

</a>

<a href="add-review.php?room_id=<?php echo $row['room_id']; ?>">

<button class="review-btn">Review</button>

</a>

</div>

</div>

<?php

}

}else{

?>

<h2 style="text-align:center">

No bookings found.

</h2>

<?php

}

?>

</div>

<footer>

© 2026 Luxury Stay Hotel

</footer>

</body>

</html>