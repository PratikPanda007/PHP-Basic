<?php
include('login.php'); // Includes Login Script

if(isset($_SESSION['login_user'])){
header("location: profile.php");
}
?>


<!DOCTYPE html>
<html>
<head>
	<title>index</title>
	<link rel="stylesheet" type="text/css" href="style.css" rel="stylesheet">

	<link rel="stylesheet" type="text/css" rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> 
</head>
<body>

	<div class="main">
		<div class="left">
			<h1>Login:</h1>
			<p>To your Account</p>
			<p class="or">or</p>
			<form>
				<input type="text" name="username" placeholder="Username">
				<input type="password" name="password" placeholder="Password">
				<input type="submit" name="submit" value="Log in!!">
			</form>

			<p class="forget"><a href="forget.html"> Forget Password?</a></p>
			<br>
			<p class="signup"><a href="signup.php"> Signup Here!!  </a></p>
		</div>

		<div class="right">
			<h1>Sign in...</h1>
			<p>with your Social profiles ;)</p>
			<div class="social">
				<button class="twitter"><i class="fa fa-twitter"></i></button>
				<button class="facebook"><i class="fa fa-facebook"></i></button>
				<button class="google"><i class="fa fa-google-plus"></i></button>
			</div>
		</div>
	</div>


</body>
</html>