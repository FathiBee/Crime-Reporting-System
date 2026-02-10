<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
	<title>
		Registration system PHP and MySQL
	</title>
	<link rel="stylesheet" type="text/css"
					href="style.css">
</head>

<body>
	
	
	<form method="post" action="user_register.php">

		<?php include('errors.php'); ?>

      <div class="header">
		<h2>Register</h2>
	  </div>
        
      <div class="input-group">
			<label>Enter fullname</label>
			<input type="text" name="fullname"
			autocomplete="off"	value="<?php echo $fullname; ?>">
		</div>

		<div class="input-group">
			<label>Enter Username</label>
			<input type="text" name="username"
			autocomplete="off"	value="<?php echo $username; ?>">
		</div>
		<div class="input-group">
			<label>Email</label>
			<input type="email" name="email"
			autocomplete="off" value="<?php echo $email; ?>">
		</div>

        <div class="input-group">
			<label>Phone number</label>
			<input type="text" name="phonenumber"
			autocomplete="off"	value="<?php echo $phonenumber; ?>">
		</div>
        
		<div class="input-group">
			<label>Enter Password</label>
			<input type="password" name="password_1">
		</div>
		<div class="input-group">
			<label>Confirm password</label>
			<input type="password" name="password_2">
		</div>
		<div class="input-group">
			<button type="submit" class="btn"
								name="reg_user">
				Register
			</button>
		</div>
		


<p>
			Already having an account?
			<a href="user_login.php">
				Login Here!
			</a>
		</p>



	</form>
</body>
</html>
