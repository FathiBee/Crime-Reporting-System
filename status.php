
<?php 
    if(isset($_POST['status']))
    {
      $fullname = $_POST['fullname'];
      $username = $_POST['username'];
      $phonenumber = $_POST['phonenumber'];
      $date = $_POST['date'];
      $place = $_POST['place'];
      $crimedetails = $_POST['crimedetails'];
      $status = $_POST['status'];
$x= array_keys($_POST);
echo $x[1];
        
       $con = mysqli_connect("localhost","root","","crime");

        $query = "insert into status (fullname,username,phonenumber,date,place,crimedetails,status) values ('$fullname','$username','$phonenumber','$date','$place','$crimedetails','$status')";

        $result = mysqli_query($con, $query);

        if($result==1)
        {       

        echo "Inserted successfully";
        
        }
        else {       

        echo "Insertion Failed";

      }      }
    
?>