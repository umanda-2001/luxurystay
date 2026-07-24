<?php

session_start();

include "../config/database.php";


// Get available rooms

$query = mysqli_query($conn,

"SELECT * FROM rooms
WHERE status='Available'"

);


?>


<!DOCTYPE html>

<html>


<head>

<title>
Luxury Stay Rooms
</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="rooms-page">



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





<!-- Hero Section -->


<section class="room-hero">


<h1>

Discover Our Luxury Rooms

</h1>


<p>

Comfort, elegance and unforgettable experiences

</p>


</section>







<!-- Search Section -->


<div class="room-search">


<form method="GET">


<input 
type="text"
name="search"
placeholder="Search rooms..."
>


<button>

Search

</button>


</form>


</div>







<h1 class="room-title">

Available Rooms

</h1>





<div class="room-grid">



<?php



while($room=mysqli_fetch_assoc($query)){



?>



<div class="luxury-room-card">



<div class="room-image">


<img src="../uploads/<?php echo $room['image']; ?>">


<span>

Available

</span>


</div>





<div class="room-content">


<h2>

<?php echo $room['room_name']; ?>

</h2>



<p class="room-type">

<?php echo $room['room_type']; ?>

</p>




<p>

👥 Capacity:

<?php echo $room['capacity']; ?>

Guests

</p>



<h3>

$

<?php echo $room['price']; ?>

<span>

/ Night

</span>


</h3>




<a href="room-details.php?id=<?php echo $room['id']; ?>">


<button>

View Room

</button>


</a>



</div>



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