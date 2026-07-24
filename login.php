<?php

session_start();

include "config/database.php";


if(isset($_POST['login'])){


$email = $_POST['email'];

$password = $_POST['password'];



$sql = "SELECT * FROM users WHERE email='$email'";


$result = mysqli_query($conn,$sql);



if(mysqli_num_rows($result)>0){


$user = mysqli_fetch_assoc($result);



if(password_verify($password,$user['password'])){


$_SESSION['user_id']=$user['id'];

$_SESSION['name']=$user['name'];

$_SESSION['role']=$user['role'];



// Redirect based on role


if($user['role']=="admin"){


header("location:admin/dashboard.php");


}

else{


header("location:user/dashboard.php");


}


exit();


}

else{


$error="Invalid Password";


}



}

else{


$error="Email not found";


}


}



?>



<!DOCTYPE html>

<html>


<head>


<title>
Luxury Stay Login
</title>



<link rel="stylesheet" href="assets/css/style.css">


</head>



<body class="login-page">



<div class="login-overlay">



<div class="login-card">



<h1>

🏨 Luxury Stay

</h1>


<h2>

Login

</h2>



<?php

if(isset($error)){


echo "<p class='error'>
$error
</p>";


}

?>



<form method="POST">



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
placeholder="Enter your password"
required>




<button name="login">

Login

</button>



<p>

Don't have an account?

<a href="register.php">

Register Now

</a>


</p>



</form>



</div>



</div>



</body>


</html>