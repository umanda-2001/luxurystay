<?php

include "../config/database.php";


$id=$_GET['id'];


// Get existing data

$query="SELECT * FROM rooms WHERE id=$id";

$result=mysqli_query($conn,$query);

$room=mysqli_fetch_assoc($result);



if(isset($_POST['update'])){


$name=$_POST['room_name'];

$type=$_POST['room_type'];

$price=$_POST['price'];

$capacity=$_POST['capacity'];

$description=$_POST['description'];



$sql="UPDATE rooms SET

room_name='$name',

room_type='$type',

price='$price',

capacity='$capacity',

description='$description'


WHERE id=$id";



if(mysqli_query($conn,$sql)){


header("location:manage-rooms.php");


}


}



?>


<h2>Edit Room</h2>


<form method="POST">


<input type="text"
name="room_name"
value="<?php echo $room['room_name']; ?>">


<br><br>


<input type="text"
name="room_type"
value="<?php echo $room['room_type']; ?>">


<br><br>


<input type="number"
name="price"
value="<?php echo $room['price']; ?>">


<br><br>


<input type="number"
name="capacity"
value="<?php echo $room['capacity']; ?>">


<br><br>


<textarea name="description">

<?php echo $room['description']; ?>

</textarea>


<br><br>


<button name="update">

Update Room

</button>


</form>