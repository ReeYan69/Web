<?php 
session_start();

if(!isset($_SESSION['username'])){


  header("Location: index.php");


}



?>


<!DOCTYPE html>
<html>
<head>
<title>Countrivia</title>
<link href="style.css" rel="stylesheet" type="text/css" id="cssPath">
<script src="https://kit.fontawesome.com/f83b229ef4.js" crossorigin="anonymous"></script>
</head>


<body>



<section id="sizeerror"> 

<center> <h1 class="title">Sorry your device is not compatible for countrivia <br>Your device width is not long enough, requiring a minimum of 1024 pixels.</h1> </center>


</section>



    <center>

    <section id="main">
        <main> 


        <table> 

            <tr class="sub-text"> 
                <th>Username</th>
                <th>High Score</th>
                <th>User Registration Date</th>
            </tr>
        <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "leaderboard";

                // Create connection
                $conn = mysqli_connect($servername,$username,$password,$dbname);
                // Check connection
                if (mysqli_connect_errno()){
                  echo "Failed to connect to MySQL: " . mysqli_connect_error();
                }
 



                $sql = "SELECT username, highscore,time FROM users ORDER BY highscore DESC" ;
                $result = mysqli_query($conn, $sql);
              
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                  }
                  
                 
                  $result = mysqli_query($conn, $sql);
                  
                  if (mysqli_num_rows($result) > 0) {
                    // output data of each row
                    while($row = mysqli_fetch_assoc($result)) {

                      echo "<tr class='sub-text'>";
                      echo "<td class='title'>" . $row["username"]. "</td> <td class='title'>".$row["highscore"]."</td> <td class='title'>".$row["time"]." </td> </tr>";
                    }
                  } else {

                    echo "<h1 class='title'> 0 results </h1>";
                  }
                  
                  mysqli_close($conn);
                  echo "</table>";
                  
                ?>
            
            <h2 > <a class="button" href="game.php">Return to Game <i class="fa-solid fa-square-arrow-up-right" aria-hidden="true"></i> </a> </h2>
            <h2 > <a class="button" href="leadprocess.php">Submit Score <i class="fa-solid fa-square-arrow-up-right" aria-hidden="true"></i> </a> </h2>';
           



        </main>

        </center>


                            



            </body> 
            </html>
       


