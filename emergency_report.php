<?php 
    if(isset($_POST['submit']))
    {
        $user_name = $_POST['user_name'];
        $date = $_POST['date'];
        $place = $_POST['place'];
        $crimedetails = $_POST['crimedetails'];
        $image = $_FILES['image'];
      
        

        $imagefilename=$image['name'];
        $imagefileerror=$image['error'];
        $imagefiletemp=$image['tmp_name'];

         $filename_separate=explode('.',$imagefilename);
         $file_extension=strtolower(end($filename_separate));

         $extension=array('jpeg','jpg','png');
         if(in_array($file_extension,$extension)){
            $upload_image='images/'.$imagefilename;
            move_uploaded_file($imagefiletemp, $upload_image);

        $con = mysqli_connect("localhost","root","","crime");

        $query = "insert into crimereport (user_name,date,place,crimedetails,image,location) values ('$user_name','$date','$place','$crimedetails','$upload_image','$location')";

        $result = mysqli_query($con, $query);

        if($result==1)
        {       

        echo "Inserted successfully";
        
        }
        else {       

        echo "Insertion Failed";

      }      }
    }
?>