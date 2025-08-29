<?php 

session_start();


//Checking if the form has actually been submitted, as users can technically access this page with a link
if ($_POST["username"] == ""){

    header("Location: index.php");
    exit();

}


else{


    //Opening Json file and making its content accessible/editable within PHP

    $data = json_decode(file_get_contents("users.json"),true);

    //Hashing password
    $_POST["password"] =hash( 'sha256',$_POST["password"]);

    //if is to check for a process to registration or login 
    if ($_POST["logintype"] == "register" && (!isset( $data[$_POST["username"]] ))){





    //adding form data in 
    $data[$_POST["username"]] = [
        "password" => $_POST["password"],
        "joindate" => date("Y-m-d"),
        "score" => 0,
        "highscore" => 0
    ];



    //updating json file and redirecting user to the home page
    file_put_contents("users.json", json_encode($data));




    $_SESSION["loggedin"] = true; 
    $_SESSION["username"] = $_POST["username"];
    header("Location: index.php");
    exit();


    }
    
    else if ($_POST["logintype" ]== "login"){


        if ($_POST["password"] == $data[$_POST["username"]]["password"]){

            $_SESSION["loggedin"] = true; 
            $_SESSION["username"] = $_POST["username"];
            header("Location: index.php");
        }

        else{

       
            $_SESSION['loginerror_login'] = true ;
            header("Location: login.php");
            
        }


    }

    else{
        $_SESSION['loginerror_register'] = true ;
        header("Location: login.php");

    }




}