<?php 
session_start();


//Kicks user to homepage if theyre not logged in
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





    <section id="main">
  

<center>





    <section id="game"> 
        <?php 

            $data = json_decode(file_get_contents("users.json"),true);

            //checking for if there is any data submittign through GET
            if($_GET){

                
                if ($_GET['options'] == "correct"){

               
                    //Opening Json file and updating the score

                    


                    
                    //updating score
                    $data[$_SESSION["username"]]['score'] = $data[$_SESSION["username"]]['score'] + 1;



                    //setting the high score

                    if ($data[$_SESSION["username"]]['score'] > $data[$_SESSION["username"]]['highscore']){


                        $data[$_SESSION["username"]]['highscore'] = $data[$_SESSION["username"]]['score']; 
                    }
                    





                }

                else{

                    //Opening Json file and updating the score

             


                    
                    //resetting score to 0
                    $data[$_SESSION["username"]]['score'] = 0;




                }

                     //updating json file
                     file_put_contents("users.json", json_encode($data));
                     // $_SESSION['answered'] = true;
                      header("Location: game.php");               
            }



        ?>



            





                    <nav>

                        <ul> 
                        <li class="ScoreBar" id='title'>  Score: <?php echo $data[$_SESSION["username"]]['score']; ?>  </li>
                        <li class="ScoreBar" id='title'>  High Score:<?php echo $data[$_SESSION["username"]]['highscore']; ?> </li> 

                        <ul>
                    </nav>


                    <h1 class="title"> Guess the country! </h1> 

                    <h2> 
                    <?php 



                        //array containing all countries then an array for storing 4 randomly selected countries

                        $countries = array("Afghanistan","Albania","Algeria","Andorra","Angola","Antigua","Argentina","Armenia","Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Bhutan","Bolivia","Bosnia-Herzegovina","Botswana","Brazil","Brunei","Bulgaria","Burkina-Faso","Burundi","Cambodia","Cameroon","Cabo-Verde","Chad","Chile","China","Colombia","Congo-Democratic-Republic-of","Congo","Costa-Rica","Cote-d-Ivoire","Croatia","Cuba","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican-Republic","Ecuador","Egypt","El-Salvador","Equatorial-Guinea","Estonia","Ethiopia","Fiji","Finland","France","Gabon","Gambia","Georgia","Germany","Ghana","Greece","Grenada","Guatemala","Guinea","Guinea-Bissau","Guyana","Haiti","Honduras","Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Israel","Italy","Jamaica","Japan","Jordan","Kazakhstan","Kenya","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Macedonia","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Mauritania","Mauritius","Mexico","Moldova","Monaco","Mongolia","Montenegro","Morocco","Mozambique","Namibia","Nepal","Netherlands","New-Zealand","Nicaragua","Niger","Nigeria","Norway","Oman","Pakistan","Palestine","Panama","Papua-New-Guinea","Paraguay","Peru","Philippines","Poland","Portugal","Qatar","Romania","Russia","Rwanda","Samoa","San-Marino","Saudi-Arabia","Senegal","Serbia","Seychelles","Sierra-Leone","Singapore","Slovakia","Slovenia","South-Africa","Korea-South","Korea-North","Spain","Sri-Lanka","St-Kitts-Nevis","St-Lucia","St-Vincent-the-Grenadines","Sudan","Suriname","Swaziland","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor-Leste","Togo","Tonga","Trinidad-and-Tobago","Tunisia","Turkey","Turkmenistan","Uganda","Ukraine","United-Arab-Emirates","United-Kingdom","United-States-of-America","Uruguay","Uzbekistan","Venezuela","Vietnam","Yemen","Zambia","Zimbabwe");


                        //array to hold all options
                        $randcountries = array();





                        //This selects 4 random countries from the countries array then validates in case of duplication
                        while (true) {
                            
                        
                            
                            for ($x = 0; $x < 4; $x++) { 
                                $randcountries[$x] = $countries[rand(0, sizeof($countries) - 1)];
                            }
                        
                        
                            if ($randcountries == array_unique($randcountries)) {
                                break; 
                            }
                        }    


                        //picking the index of the random country for the answer 
                        $answer = rand(0,3);

                        echo "<img src='flags/flag-of-".$randcountries[$answer].".png' >"; 
                        
                    ?>


                    <br><br>

                    <form action="" class='sub-text'method="GET"> 


                        <?php 

                            for ($loop=0; $loop<4; $loop++){


                                if($loop != $answer){

                                    echo $randcountries[$loop]. "<input class='sub-text' type='radio' name='options' value='wrong' checked method='GET' id='options'>";




                                }

                                else{
                                    
                                    echo $randcountries[$loop]. "<input class='sub-text'type='radio' name='options' value='correct' checked method='GET' id='options'>";
                                    


                                }

                                if($loop !=3){
                                    echo "<br>";
                                }
                            }

                        ?>

                            <br><br>
                            <input type="submit" class="button" >
                            <h2 > <a class='button'href ='leaderboard.php'>View Leaderboard <i class="fa-solid fa-square-arrow-up-right" aria-hidden="true"></i> </a> </h2>
                        
                            <h2 > <a class='button'  href ='index.php'>Return to Home <i class="fa-solid fa-square-arrow-up-right" aria-hidden="true"></i></a> </h2>
                    </form>

                    <br> 


                    <div> 

                            
                    
                    </div>

                </h2>

            </section>


                        </section> 

    


                            



            </body> 
            </html>
       


