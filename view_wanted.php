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
$sql = "SELECT * from wanted";
$result = $mysqli->query($sql);
$mysqli->close();
  


?>
<!-- HTML code to display data in tabular format -->
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>WANTED.....!</title>
	<!-- CSS FOR STYLING THE PAGE -->
	<link rel="stylesheet" href="viewwanted.css">
    <style>
        img{
            width: 100px;
        }
    </style>
</head>

<body>
	<section>
	  <div class= main>
		<h1>MOST WANTED....!</h1>
		<!-- TABLE CONSTRUCTION -->
		<table>
			<tr>
                <th>ID</th>
				<th>NAME</th>
				<th>PLACE</th>
                <th>IMAGE</th>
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
                <td><?php echo $rows['id'];?></td>
				<td><?php echo $rows['name'];?></td>
				<td><?php echo $rows['place'];?></td>
                <td><?php echo'<img src='.$image.'>'?></td>
			</tr>
			<?php
				}
			?>
		</table>
	  </div>
	</section>
</body>

</html>
