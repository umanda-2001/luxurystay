<?php

session_start();

include "../config/database.php";


// Check customer login

if(!isset($_SESSION['user_id'])){

    header("location:../login.php");
    exit();

}



// Check room id

if(!isset($_GET['room_id'])){

    header("location:rooms.php");
    exit();

}



$room_id = $_GET['room_id'];

$user_id = $_SESSION['user_id'];




// Submit review

if(isset($_POST['submit'])){


    $rating = $_POST['rating'];

    $comment = $_POST['comment'];



    $sql = "INSERT INTO reviews

    (user_id, room_id, rating, comment)

    VALUES

    ('$user_id',
     '$room_id',
     '$rating',
     '$comment')";



    if(mysqli_query($conn,$sql)){


        header("location:room-details.php?id=$room_id");

        exit();


    }

    else{

        echo "Review submission failed";

    }


}



?>



<!DOCTYPE html>

<html>


<head>

<title>
Write Review
</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body>



<!-- Navigation -->


<div class="navbar">


<div class="logo">

Luxury Stay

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


<a href="../logout.php">
Logout
</a>


</div>


</div>





<div class="form-container">


<h1>
Write Your Review ⭐
</h1>



<form method="POST">



<label>

Rating

</label>


<select name="rating" required>


<option value="5">

⭐⭐⭐⭐⭐ (Excellent)

</option>


<option value="4">

⭐⭐⭐⭐ (Very Good)

</option>


<option value="3">

⭐⭐⭐ (Good)

</option>


<option value="2">

⭐⭐ (Average)

</option>


<option value="1">

⭐ (Poor)

</option>


</select>




<label>

Your Comment

</label>


<textarea 

name="comment"

rows="5"

placeholder="Write your experience..."

required>

</textarea>



<br><br>



<button name="submit">

Submit Review

</button>



</form>


</div>




<footer>

© 2026 Luxury Stay Hotel

</footer>




</body>

</html>