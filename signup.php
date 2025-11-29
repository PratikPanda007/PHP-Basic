<?php
  $msg = "";
  session_start();
  // connect to database
  $db = mysql_connect("localhost", "root", "") or die("Could not connect database");
  mysql_select_db("table", $db) or die("Could not select database");
  mysql_set_charset('UTF-8', $db);

  if (isset($_POST['reg']))
  {
    $username = mysql_real_escape_string($_POST['user']);
    $password = mysql_real_escape_string($_POST['pass']);
    $email = mysql_real_escape_string($_POST['email']);
    $mob = mysql_real_escape_string($_POST['mob']);
    $dob= mysql_real_escape_string($_POST['dob']);


 
   if(empty($username) || empty($password) || empty($email) || empty($mob) || empty($dob))
          {
	      $msg = 'Please enter your name and password mobile number and valid email address to create your account';
          }
    else{
             $query  = "INSERT INTO `my`.`table` (`username`, `password`, `mob`, `email`,`dob`) VALUES ('".$username."', '".$password."',  '".$mob."',  '".$email."', '".$dob."')";
             $retval = mysql_query($query);       
             if(!$retval)
                  $msg = 'Could not enter data:' . mysql_error();
             else{
                  $msg = 'data entered';
              }
      }
   }



?>
<!DOCTYPE html>
<html>
<head>
  <title>Signup</title>

  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body class="bodysignup">
  <br><br>
<marquee bgcolor="yellow" style="color:red" hspace="5%"> Welcome!! </marquee>
  <div class="mainsignup">
    <div class="center">
      <form class="formsignup">
        Name: <input type="text" name="name" placeholder="Your Name Here..."><br><br>
        Phone Number: <input type="number" name="mob" placeholder="Your Phone number here"><br><br>
        Email ID: <input type="email" name="email" placeholder="abc@domain.com"><br><br>
        Password: <input type="password" name="password" placeholder="Enter your Password..."><br><br>
        D.O.B: <input type="date" name="dob"><br><br>
        <input type="submit" name="reg">
      </form>
    </div>
  </div>

</body>
</html>