<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="updatewanted.css">
    <title>wanted</title>
</head>
<body>
    <div class="main">
<form action="update_action.php" method="POST" enctype="multipart/form-data">
    <h1>ADD CRIMINAL DETAILS</h1>
  <ul>
    <li>
      <label >Name:</label>
      <input type="text" id="" name="name" autocomplete="off"/>
    </li>
    <li>
      <label >Place</label>
      <input type="text" id="" name="place" autocomplete="off" />
    </li>
    <li>
      <label >Image</label>
      <input type="file" name="file">
    </li>

  </ul>
  <input  class ="button" type="submit" name="submit" value="Submit" />
</form>
</div>
</body>
</html>