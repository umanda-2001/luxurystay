<?php

include "config/database.php";


if(isset($_POST['register'])){


$name = $_POST['name'];

$email = $_POST['email'];

$password = $_POST['password'];



// Encrypt password

$hashed_password = password_hash(
$password,
PASSWORD_DEFAULT
);



// Default customer role

$role = "customer";



$sql = "INSERT INTO users
(name,email,password,role)

VALUES

('$name',
'$email',
'$hashed_password',
'$role')";



if(mysqli_query($conn,$sql)){


header("location:login.php");


exit();


}

else{


$error="Registration Failed";


}



}


?>



<!DOCTYPE html>

<html>


<head>


<title>

Luxury Stay Register

</title>



<link rel="stylesheet" href="assets/css/style.css">


</head>



<body class="register-page">



<div class="register-overlay">



<div class="register-card">



<h1>

🏨 Luxury Stay

</h1>


<h2>

Create Account

</h2>



<?php

if(isset($error)){


echo "

<p class='error'>

$error

</p>

";


}

?>



<form method="POST">



<label>

Full Name

</label>


<input 

type="text"

name="name"

placeholder="Enter your name"

required>




<label>

Email

</label>


<input 

type="email"

name="email"

placeholder="Enter your email"

required>





<label>

Password

</label>


<input 

type="password"

name="password"

placeholder="Create password"

required>





<button name="register">

Register

</button>




<p>

Already have an account?


<a href="login.php">

Login

</a>


</p>




</form>


</div>


</div>



</body>

</html>