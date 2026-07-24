<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="admin"){

header("location:../login.php");
exit();

}


// Count rooms

$roomQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM rooms");

$rooms=mysqli_fetch_assoc($roomQuery);


// Count users

$userQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users WHERE role='customer'");

$users=mysqli_fetch_assoc($userQuery);


// Count bookings
$pendingQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings 
WHERE booking_status='Pending'");

$pending=mysqli_fetch_assoc($pendingQuery);



$confirmedQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings 
WHERE booking_status='Confirmed'");

$confirmed=mysqli_fetch_assoc($confirmedQuery);



$cancelledQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings 
WHERE booking_status='Cancelled'");

$cancelled=mysqli_fetch_assoc($cancelledQuery);

$bookingQuery=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings");

$bookings=mysqli_fetch_assoc($bookingQuery);



?>


<!DOCTYPE html>
<html>

<head>

<title>
Admin Dashboard
</title>


<link rel="stylesheet" href="../assets/css/admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>


<body>


<div class="sidebar">


<h2>
Luxury Stay
</h2>


<a href="dashboard.php">
Dashboard
</a>


<a href="manage-rooms.php">
Rooms
</a>


<a href="bookings.php">
Bookings
</a>


<a href="../logout.php">
Logout
</a>


</div>




<div class="main">


<h1>
Admin Dashboard
</h1>



<div class="cards">


<div class="card">

<h3>
Total Rooms
</h3>

<p>
<?php echo $rooms['total']; ?>
</p>

</div>



<div class="card">

<h3>
Customers
</h3>

<p>
<?php echo $users['total']; ?>
</p>

</div>



<div class="card">

<h3>
Bookings
</h3>

<p>
<?php echo $bookings['total']; ?>
</p>

</div>



</div>
<div class="chart-box">

<h2>
Booking Status
</h2>


<canvas id="bookingChart"></canvas>


</div>



<h2>
Welcome <?php echo $_SESSION['name']; ?>
</h2>



</div>
<script>


const ctx = document
.getElementById('bookingChart');


new Chart(ctx, {


type:'doughnut',


data:{


labels:[
'Pending',
'Confirmed',
'Cancelled'
],


datasets:[{

data:[

<?php echo $pending['total']; ?>,

<?php echo $confirmed['total']; ?>,

<?php echo $cancelled['total']; ?>

]


}]


},


options:{

responsive:true

}


});


</script>


</body>

</html>