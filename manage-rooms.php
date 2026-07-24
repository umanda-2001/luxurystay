<?php

session_start();

include "../config/database.php";


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="admin"){

    header("location:../login.php");

}


$sql = "SELECT * FROM rooms";

$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>Manage Rooms</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>


<h1>Manage Hotel Rooms</h1>


<a href="add-room.php">
+ Add New Room
</a>


<br><br>


<table border="1" cellpadding="10">


<tr>

<th>Image</th>

<th>Room Name</th>

<th>Type</th>

<th>Price</th>

<th>Capacity</th>

<th>Status</th>

<th>Actions</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>

<img src="../uploads/<?php echo $row['image']; ?>"
width="120">

</td>


<td>

<?php echo $row['room_name']; ?>

</td>


<td>

<?php echo $row['room_type']; ?>

</td>


<td>

$<?php echo $row['price']; ?>

</td>


<td>

<?php echo $row['capacity']; ?>

Guests

</td>


<td>

<?php echo $row['status']; ?>

</td>


<td>


<a href="edit-room.php?id=<?php echo $row['id']; ?>">

Edit

</a>



|


<a href="delete-room.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this room?')">

Delete

</a>


</td>


</tr>



<?php

}

?>


</table>


</body>

</html>