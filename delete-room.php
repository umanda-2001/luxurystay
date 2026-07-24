<?php

include "../config/database.php";


if(isset($_GET['id'])){


$id = $_GET['id'];


// Delete room image first

$getImage = "SELECT image FROM rooms WHERE id=$id";

$result = mysqli_query($conn,$getImage);

$row = mysqli_fetch_assoc($result);


$image = $row['image'];


// Delete image from uploads folder

if(file_exists("../uploads/".$image)){

    unlink("../uploads/".$image);

}


// Delete room record

$sql = "DELETE FROM rooms WHERE id=$id";


if(mysqli_query($conn,$sql)){

    header("location:manage-rooms.php");

}
else{

    echo "Delete failed";

}


}

?>