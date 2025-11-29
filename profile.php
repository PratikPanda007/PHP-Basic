<?php
include('session.php');

  $msg = "";
  //session_start();
  // connect to database
  $db = mysql_connect("localhost", "root", "") or die("Could not connect database");
  mysql_select_db("my", $db) or die("Could not select database");

  if (isset($_POST['reg']))
  {
    $code = mysql_real_escape_string($_POST['code']);
    $op = mysql_real_escape_string($_POST['op']);

    //$query  = "INSERT INTO `epiz_21305785_company`.`login` (`code`, `op`) VALUES ('".$code."', '".$op."')";
   // $retval = mysql_query($query);

	/// UPDATE QUERY
	$query	= "UPDATE `my`.`table` SET  `code` = '$code', `op` = '$op' WHERE `login`.`username` = '$login_session'";
	$retval	= mysql_query($query);


    if(!$retval)
       $msg = 'Could not enter data:' . mysql_error();
    else
       $msg = "Entered data successfully\n";
   }


?>
<!DOCTYPE html>
<html>
<head>
<title>Your Home Page</title>
<link href="style.css" rel="stylesheet" type="text/css">
</head>
<body>
<div id="profile">
<b id="welcome">Welcome : <i><?php echo $login_session; ?></i></b>
<b id="logout"><a href="logout.php">Log Out</a></b>
</div>

<div>
<form action="" method="post">
<br>
      <label>Enter Your Code :</label><br>
<br>
       <textarea rows="100" cols="150" name="code" placeholder="Hii!!!  Wite your Text Here :)"></textarea>
      <label>Enter Your Output :</label><br>
        <input type="text" name="op" id="op"/><br>
        <input type="submit" name="reg" value="Submit" id="codesub"/><br>
        <<?php echo "Code successfully Submitted"; ?>;
    </form>
 <?php echo "<h2>".$msg."</h2>";?>
</div>

</body>
</html>