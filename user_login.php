<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
	<title>
		Login and Registration
	</title>
	
	<link rel="stylesheet" type="text/css"
			href="style.css">
</head>
<body>
	
	
	<form method="post" action="user_login.php">
        
    <div class="header">
		<h2>Login Here!</h2>
	</div>
		<?php include('errors.php'); ?>

		<div class="input-group">
			<label>Enter Username</label>
			<input type="text" name="username" autocomplete="off" >
		</div>
		<div class="input-group">
			<label>Enter Password</label>
			<input type="password" name="password">
		</div>
		<div class="input-group">
			<button type="submit" class="btn"
						name="login_user">
				Login
			</button>
		</div>
		


<p>
			New Here?
			<a href="user_register.php">
				Click here to register!
			</a>
		</p>



	</form>
</body>

</html>
