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




    <section id="main">
        <main> 
 


        <center>

        <div id="info">
            <h1 class="title">Countrivia</h1>


            


            <?php
            session_start();
                if (isset($_SESSION["username"])){ 
                echo "<script> function showGame(){ document.getElementById('game').style.display = 'block';document.getElementById('info').style.display = 'none'}</script>";
            

                }

            ?>
            
                <h3 class="sub-text">Countrivia is the web based country guessing game based on flags. It is made for desktops  </h3>
                <?php if (!isset($_SESSION["username"])){echo "<h2 > <a class='button'href ='login.php'>You must be registered to play <i class='fa-solid fa-square-arrow-up-right' aria-hidden='true'></i> </a> </h2>";}else{echo "<h2> <a class='button' href='game.php'>Play <i class='fa-solid fa-square-arrow-up-right' aria-hidden='true'></i></a> </h2> <h2 > <a class='button' id='red' href ='logout.php'>Logout <i class='fa-solid fa-square-arrow-up-right' aria-hidden='true'></i></a> </h2>";} ?> 
            </div>


        </main>

       





                    <br> 


                    <div> 

                            
                    
                    </div>

                </h2>

            </section>


                        </section> 

    


                            



            </body> 
            </html>
        



