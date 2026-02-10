
<?php

// Starting the session, to use and
// store data in session variable
session_start();

// If the session variable is empty, this
// means the user is yet to login
// User will be sent to 'login.php' page
// to allow the user to login
if (!isset($_SESSION['username'])) {
	$_SESSION['msg'] = "You have to log in first";
	header('location:user_login.php');
}

// Logout button will destroy the session, and
// will unset the session variables
// User will be headed to 'login.php'
// after logging out
if (isset($_GET['logout'])) {
	session_destroy();
	unset($_SESSION['username']);
	header("location: user_login.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>userhome</title>
    <link rel="stylesheet" href="user_home.css">
</head>
<body>
  <div class="main">
   <div class="menu">
    <ul>
     <div class="type">
      <ul>
        <li><a href="crimereport.php">Report&nbsp;crime</a></li>
        <li><a href="emergency.php">Emergency</a></li>
        <li><a href="viewstatus.php">View&nbsp;status</a></li>
        <li><a href="view_wanted.php">Wanted</a></li>
      </ul>
      </div>
    </ul>
   </div>
    <div class="container s1">
    <br>
    <h1 class="s2"><strong>Welcome to Online Crime Reporting Portal</strong></h1>
    <hr>
    <p class="s2"><i>Register complains about any mishap, online easily</i></p>
    <div class="row">
      <ul>
       <li><div class="col-sm">
         <img style="width: 80%; height: 60%" src="eye.png" alt="">
          <br>
          <br>
          <h3 class="s3">Witness Crime</h3>
        </div></li>
       <li><div class="col-sm">
          <img style="width: 60%; height: 60%" src="pencil.png" alt="">
          <br>
          <br>
          <h3>Report About it</h3>
        </div></li>
       <li><div class="col-sm">
          <img style="width: 80%; height: 60%" src="hands.png" alt=""> 
          <br>
          <br>
          <h3>And we will take action</h3>
        </div></li>
      </ul>
      </div>
</div>
</div>
</body>
</html>

