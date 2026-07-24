<?php

session_start();

include "../config/database.php";


if(!isset($_GET['id'])){

    header("location:rooms.php");
    exit();

}


$id=$_GET['id'];



$query=mysqli_query($conn,

"SELECT * FROM rooms WHERE id='$id'"

);


$room=mysqli_fetch_assoc($query);



if(!$room){

echo "Room not found";

exit();

}


?>



<!DOCTYPE html>

<html>


<head>


<title>

<?php echo $room['room_name']; ?>

</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>


<body>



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





<!-- Room Gallery -->


<section class="room-gallery">



<img id="mainImage"

src="../uploads/<?php echo $room['image']; ?>"

>



<div class="thumbnail">


<img onclick="changeImage(this)"

src="../uploads/<?php echo $room['image']; ?>">



<img onclick="changeImage(this)"

src="../uploads/room4.jpg">



<img onclick="changeImage(this)"

src="../uploads/room3.jpg">



</div>



</section>








<div class="details-container">





<!-- Room Information -->


<div class="room-info">


<h1>

<?php echo $room['room_name']; ?>

</h1>



<h3 class="gold">

<?php echo $room['room_type']; ?>

</h3>



<p>

<?php echo $room['description']; ?>

</p>




<h2>

Room Facilities

</h2>



<div class="facilities">


<div>
  🛏️
  <br>
  King Bed
</div>



<div>
📶
<br>
Free WiFi
</div>



<div>
❄️
<br>
Air Conditioning
</div>



<div>
🚿
<br>
Luxury Bathroom
</div>



<div>
🍽️
<br>
Breakfast
</div>



<div>
🏊
<br>
Swimming Pool
</div>



</div>




</div>









<!-- Booking Card -->


<div class="booking-card">


<h2>

Book This Room

</h2>



<h1>

$

<?php echo $room['price']; ?>


<span>

/night

</span>

</h1>




<p>

👥

<?php echo $room['capacity']; ?>

Guests

</p>




<hr>



<?php

if(isset($_SESSION['user_id'])){


?>


<a href="book-room.php?id=<?php echo $room['id']; ?>">


<button>

Reserve Now

</button>


</a>



<?php


}

else{


?>


<a href="../login.php">


<button>

Login To Book

</button>


</a>



<?php

}

?>



</div>



</div>







<!-- Reviews -->


<div class="review-section">


<h1>

Customer Reviews ⭐

</h1>


<?php


$reviews=mysqli_query($conn,


"SELECT reviews.*,users.name

FROM reviews

JOIN users

ON reviews.user_id=users.id

WHERE room_id='$id'"

);



while($review=mysqli_fetch_assoc($reviews)){


?>


<div class="review-box">


<h3>

<?php echo $review['name']; ?>

</h3>



<p>

<?php

for($i=0;$i<$review['rating'];$i++)

{

echo "⭐";

}

?>

</p>


<p>

<?php echo $review['comment']; ?>

</p>



</div>



<?php

}

?>



<a href="add-review.php?room_id=<?php echo $id; ?>">


<button>

Write Review ⭐

</button>


</a>


</div>







<script>


function changeImage(image){


document.getElementById("mainImage").src=image.src;


}


</script>





<footer>

© 2026 Luxury Stay Hotel

</footer>



</body>


</html>