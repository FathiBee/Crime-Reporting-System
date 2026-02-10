<?php 
    if(isset($_POST['submit']))
    {
        $name = $_POST['name'];
        $place = $_POST['place'];
        $image = $_FILES['file'];
        
        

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

        $query = "insert into wanted (name,place,image) values ('$name','$place','$upload_image')";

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