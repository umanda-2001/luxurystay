<?php

session_start();

include "../config/database.php";


// Check login

if(!isset($_SESSION['user_id'])){

    header("location:../login.php");

    exit();

}



$user_id = $_SESSION['user_id'];

$name = $_SESSION['name'];



// Count available rooms

$roomQuery = mysqli_query($conn,

"SELECT COUNT(*) AS total 
FROM rooms 
WHERE status='Available'"

);

$rooms = mysqli_fetch_assoc($roomQuery);

$totalRooms = $rooms['total'];




// Count bookings

$bookingQuery = mysqli_query($conn,

"SELECT COUNT(*) AS total
FROM bookings
WHERE user_id='$user_id'"

);

$booking = mysqli_fetch_assoc($bookingQuery);

$totalBookings = $booking['total'];




// Count reviews

$reviewQuery = mysqli_query($conn,

"SELECT COUNT(*) AS total
FROM reviews
WHERE user_id='$user_id'"

);

$review = mysqli_fetch_assoc($reviewQuery);

$totalReviews = $review['total'];





// Get rooms

$roomList = mysqli_query($conn,

"SELECT * FROM rooms
WHERE status='Available'
LIMIT 3"

);



?>


<!DOCTYPE html>

<html>

<head>

<title>
Customer Dashboard
</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="dashboard-page">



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


<a href="../logout.php">
Logout
</a>


</div>


</div>





<!-- Welcome Section -->


<section class="welcome-section">


<h1>

Welcome,

<?php echo $name; ?>

👋

</h1>



<p>

Enjoy a comfortable and luxurious stay with us.

</p>



<a href="rooms.php">

<button>

Explore Rooms

</button>

</a>


</section>






<!-- Statistics -->


<div class="stats-container">



<div class="stat-card">

<h2>

<?php echo $totalRooms; ?>

</h2>


<p>
Available Rooms
</p>


</div>





<div class="stat-card">

<h2>

<?php echo $totalBookings; ?>

</h2>


<p>
My Bookings
</p>


</div>





<div class="stat-card">

<h2>

<?php echo $totalReviews; ?>

</h2>


<p>
My Reviews
</p>


</div>



</div>







<!-- Featured Rooms -->


<h1 class="section-title">

Featured Rooms

</h1>



<div class="room-container">


<?php

while($row=mysqli_fetch_assoc($roomList)){


?>



<div class="room-card">



<img src="../uploads/<?php echo $row['image']; ?>">



<h3>

<?php echo $row['room_name']; ?>

</h3>



<p>

Type:

<?php echo $row['room_type']; ?>

</p>



<p>

Price:

$

<?php echo $row['price']; ?>

/ Night

</p>




<a href="room-details.php?id=<?php echo $row['id']; ?>">


<button>

View Details

</button>


</a>



</div>



<?php

}

?>



</div>






<footer>

© 2026 Luxury Stay Hotel

</footer>



</body>

</html>