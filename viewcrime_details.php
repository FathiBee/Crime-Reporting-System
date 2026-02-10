<!-- PHP code to establish connection with the localserver -->
<?php

// Username is root
$user = 'root';
$password = '';

// Database name is geeksforgeeks
$database = 'crime';

// Server is localhost with
// port number 3306
$servername='localhost:3306';
$mysqli = new mysqli($servername, $user,
				$password, $database);

// Checking for connections
if ($mysqli->connect_error) {
	die('Connect Error (' .
	$mysqli->connect_errno . ') '.
	$mysqli->connect_error);
}
//SELECT fullname,username,email,phonenumber,date,place,address,image FROM users,crimereport WHERE users.username=crimereport.username;
// SQL query to select data from database
$sql = "SELECT fullname,username,email,phonenumber,date,place,crimedetails,image,location FROM users,crimereport WHERE users.username=crimereport.user_name;";
$result = $mysqli->query($sql);
$mysqli->close();
  


?>
<!-- HTML code to display data in tabular format -->
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>CRIME Details</title>
	<!-- CSS FOR STYLING THE PAGE -->
	<link rel="stylesheet" href="viewcrime_details.css">
	<style>
        img{
            width: 100px;
        }
    </style>
</head>

<body>
	<section>
	  <div class= main>
		<h1>CRIME DETAILS</h1>
		<!-- TABLE CONSTRUCTION -->
		<table>
			<tr>
				<th>FULLNAME</th>
				<th>USERNAME</th>
				<th>EMAIL</th>
				<th>PHONENUMBER</th>
				<th>DATE</th>
				<th>PLACE</th>
				<th>CRIME DETALS</th>
                <th>IMAGE</th>
				<th>LOCATION</th>
			</tr>
			<!-- PHP CODE TO FETCH DATA FROM ROWS -->
			<?php
				// LOOP TILL END OF DATA
				while($rows=$result->fetch_assoc())
				{    $image=$rows['image'];
			?>		
		
			<tr>
				<!-- FETCHING DATA FROM EACH
					ROW OF EVERY COLUMN -->
				<td><?php echo $rows['fullname'];?></td>
				<td><?php echo $rows['username'];?></td>
				<td><?php echo $rows['email'];?></td>
				<td><?php echo $rows['phonenumber'];?></td>
				<td><?php echo $rows['date'];?></td>
				<td><?php echo $rows['place'];?></td>
				<td><?php echo $rows['crimedetails'];?></td>
                <td><?php echo'<img src='.$image.'>'?></td>
				<td><?php echo $rows['location'];?></td>
			</tr>
			<?php
				}
			?>
		</table>
	  </div>
	</section>
</body>

</html>
