<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="admin"){

    header("location:../login.php");
    exit();

}


$sql="

SELECT 

bookings.*,

users.name,

users.email,

rooms.room_name,

rooms.room_type


FROM bookings


INNER JOIN users

ON bookings.user_id = users.id


INNER JOIN rooms

ON bookings.room_id = rooms.id


ORDER BY bookings.id DESC


";


$result=mysqli_query($conn,$sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>
Manage Bookings
</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>


<h1>
Customer Bookings
</h1>


<table border="1">


<tr>

<th>Customer</th>

<th>Email</th>

<th>Room</th>

<th>Type</th>

<th>Check In</th>

<th>Check Out</th>

<th>Guests</th>

<th>Status</th>

<th>Action</th>


</tr>



<?php

while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>

<?php echo $row['name']; ?>

</td>


<td>

<?php echo $row['email']; ?>

</td>


<td>

<?php echo $row['room_name']; ?>

</td>


<td>

<?php echo $row['room_type']; ?>

</td>


<td>

<?php echo $row['check_in']; ?>

</td>


<td>

<?php echo $row['check_out']; ?>

</td>


<td>

<?php echo $row['guests']; ?>

</td>


<td>

<?php echo $row['booking_status']; ?>

</td>


<td>


<a href="update-booking.php?id=<?php echo $row['id']; ?>&status=Confirmed">

Approve

</a>


<br>


<a href="update-booking.php?id=<?php echo $row['id']; ?>&status=Cancelled">

Reject

</a>


</td>


</tr>


<?php

}

?>


</table>


</body>

</html>