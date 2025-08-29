


<!DOCTYPE html>
<html>
<head>
<link href="style.css" rel="stylesheet" type="text/css" id="cssPath">
<meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>

<?php
session_start();
if(isset($_SESSION['username'])){


header("Location: index.php");


}
?>

<section id="sizeerror"> 

<center> <h1 class="title">Sorry your device is not compatible for countrivia <br>Your device width is not long enough, requiring a minimum of 1024 pixels.</h1> </center>


</section>



    <section id="main">
<div class="card">

  <div class="container">
    <center> 
        <h1 id="form" class="title"><b>Countrivia Registration</b></h1> 
        
        <form  method="POST" action="process.php">
            <h2 class="title">Username (3 characters minimum)*</h2> 
            <input type="text" name="username" minlength="3"required pattern="[A-Za-z]+" >

            <h2 class="title">Password (8 characters minimum)* </h2> 
            <input type="text" name="password" minlength="8"required pattern="[A-Za-z]+"  >

            <br><br>
            


            <!--This is a hidden input to identify if the user is attempting to login as an existing user or to create a new login for the existing user-->
            
            <input type="hidden" id="logintype"name="logintype" value="register">
            
            <input type="submit" value="register" id="formbutton">


            
            <script>


            function registerView(){

              //https://stackoverflow.com/questions/3715047/how-to-reload-a-page-using-javascript
              location.reload()
            }

              function LoginView(){

                //Changes form to login view
                document.getElementById("login").textContent = "Not a user? Register"
                document.getElementById("form").textContent = "Enter Countrivia details to login"
                document.getElementById("formbutton").value = "Login"
                document.getElementById("login").onclick = registerView
                document.getElementById("logintype").value = "login"
                
                
                document.getElementById("error-register").style.display = "none"


                console.log(document.getElementById("logintype").value)


              }


            </script>
            <h6 id="form" class="sub-text"><b>Only alphabetical characters are permitted.</b></h6> 

            <h5 id="login" class="sub-text" onclick="LoginView()">Already registered? Login </h5>

            <?php 
            
            
            if (isset($_SESSION['loginerror_login']) && $_SESSION['loginerror_login'] == true ){

              echo "<script>LoginView()</script>";
              echo "<h6 id='form' class='sub-text'><b>WRONG USERNAME OR PASSWORD ENTERED</b></h6> ";
              $_SESSION['loginerror_login'] = false;

            }

            if (isset($_SESSION['loginerror_register']) && $_SESSION['loginerror_register'] == true ){

              echo "<h6 id='error-register' class='sub-text'><b>USERNAME ALREADY EXISTS</b></h6> ";
              $_SESSION['loginerror_register'] = false;

            }
        
        ?>


        </form>

    </center>
  </div>
</div>
</section>
</body>
</html> 



