<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id'])){

header("location:../login.php");

exit();

}


$user_id=$_SESSION['user_id'];



// Get user details

$query=mysqli_query($conn,

"SELECT * FROM users WHERE id='$user_id'"

);


$user=mysqli_fetch_assoc($query);



// Count bookings

$count=mysqli_fetch_assoc(mysqli_query($conn,

"SELECT COUNT(*) AS total 

FROM bookings 

WHERE user_id='$user_id'"

));




// Update profile


if(isset($_POST['update'])){


$name=$_POST['name'];

$email=$_POST['email'];

$phone=$_POST['phone'];



mysqli_query($conn,

"

UPDATE users SET

name='$name',

email='$email',

phone='$phone'

WHERE id='$user_id'

"

);



header("location:profile.php");


}




?>



<!DOCTYPE html>

<html>


<head>


<title>

My Profile

</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="profile-page">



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






<!-- Profile Header -->


<section class="profile-header">


<div>


<h1>

My Profile

</h1>


<p>

Manage your account information

</p>


</div>


</section>







<div class="profile-container">





<!-- Profile Card -->


<div class="profile-card">


<div class="profile-avatar">

👤

</div>



<h2>

<?php echo $user['name']; ?>

</h2>



<p>

<?php echo $user['email']; ?>

</p>



<div class="profile-stat">


<h2>

<?php echo $count['total']; ?>

</h2>


<p>

Total Bookings

</p>


</div>



</div>








<!-- Edit Form -->


<div class="profile-form">


<h2>

Update Profile

</h2>



<form method="POST">


<label>

Full Name

</label>


<input

type="text"

name="name"

value="<?php echo $user['name']; ?>"

required>



<label>

Email

</label>


<input

type="email"

name="email"

value="<?php echo $user['email']; ?>"

required>



<label>

Phone Number

</label>


<input

type="text"

name="phone"

value="<?php echo $user['phone']; ?>"

>



<button name="update">

Save Changes

</button>



</form>


</div>



</div>








<footer>

© 2026 Luxury Stay Hotel

</footer>



</body>


</html>