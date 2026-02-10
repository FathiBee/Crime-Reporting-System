<html lang="en">
<head>
    <title>crimereport</title>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <link rel="stylesheet" type="text/css" href="crime_report.css">
</head>
<body>

        <form action="emergency_report.php" method="post" enctype="multipart/form-data">
                     
                    <div class=form>
                    <h1>CRIME REPORT</h1>
                        <div class= report>
                        <div class=textbox>
                               <lable >Username: </lable>
                               <input type="text" name="user_name" autocomplete="off" required>
                            </div>
                            <div class=textbox>
                               <lable >Date: </lable>
                               <input type="date" name="date" placeholder="Date" autocomplete="off" required>
                            </div>
                            <div class=textbox>
                               <lable align="right">Place:</lable>
                               <input type="text" name="place" autocomplete="off" required/><br>
                            </div>

                            <div class=textbox>
                               <lable align="right">Crime Details:</lable>
                               <input type="text" name="crimedetails" autocomplete="off" required/><br>
                            </div>

                            <div class=textbox>
                                <lable align="right">Image:</lable>  <br>                          
                                <input type="file" name="image" id="profile-img" required/><br>
                                    <img  id="profile-img-tag" width="100px" />

                                     <script type="text/javascript">
                                        function readURL(input) {
                                            if (input.files && input.files[0]) {
                                                var reader = new FileReader();
                                                
                                                reader.onload = function (e) {
                                                    $('#profile-img-tag').attr('src', e.target.result);
                                                }
                                                reader.readAsDataURL(input.files[0]);
                                            }
                                        }
                                        $("#profile-img").change(function(){
                                            readURL(this);
                                        });
                                    </script><br> 
                                    
                            </div>
                            
                            <div class=textbox>
                               <lable align="right">Location:</lable>
                               
                            
                               <button onclick="getLocation()" >click here</button>
                               <p id="demo" name="location"></p>

                              <script>
                                var x = document.getElementById("demo");

                                function getLocation() {
                                     if (navigator.geolocation) {
                                          navigator.geolocation.watchPosition(showPosition);
                                     } else { 
                                          x.innerHTML = "Geolocation is not supported by this browser.";
                                       }
                                    }
    
                                function showPosition(position) {
                                   x.innerHTML="Latitude: " + position.coords.latitude + 
                                  "<br>Longitude: " + position.coords.longitude;
                                  }
                              </script>


                            </div>

                    
                            <input  class ="button" type="submit" name="submit" value="Submit" />
                    </div>                 
                </div>
        </form>
</body>
</html> 



