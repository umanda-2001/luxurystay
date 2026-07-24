<?php

include "../config/database.php";


if(isset($_POST['add'])){


$name=$_POST['room_name'];

$type=$_POST['room_type'];

$price=$_POST['price'];

$capacity=$_POST['capacity'];

$description=$_POST['description'];


$image=$_FILES['image']['name'];

$tmp=$_FILES['image']['tmp_name'];


move_uploaded_file(
$tmp,
"../uploads/".$image
);



$sql="INSERT INTO rooms
(room_name,room_type,price,capacity,description,image)

VALUES

('$name',
'$type',
'$price',
'$capacity',
'$description',
'$image')";


if(mysqli_query($conn,$sql)){

echo "Room Added Successfully";

}


}

?>


<h2>Add New Room</h2>


<form method="POST" enctype="multipart/form-data">


<input type="text" 
name="room_name"
placeholder="Room Name">


<br><br>


<input type="text"
name="room_type"
placeholder="Room Type">


<br><br>


<input type="number"
name="price"
placeholder="Price">


<br><br>


<input type="number"
name="capacity"
placeholder="Capacity">


<br><br>


<textarea name="description"
placeholder="Room Description"></textarea>


<br><br>


<input type="file"
name="image">


<br><br>


<button name="add">
Add Room
</button>


</form>