<?php

session_start();


if (isset($_SESSION['username'])){

    $data = json_decode(file_get_contents("users.json"),true);

    
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "leaderboard";


    // Create connection
    $conn = mysqli_connect($servername,$username,$password,$dbname);
    // Check connection
    if (mysqli_connect_errno()){
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }
 



    $sql = "SELECT username FROM users WHERE username = '".$_SESSION['username']."'" ;
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $sql = "UPDATE users SET highscore = " . $data[$_SESSION['username']]["highscore"] . " WHERE username = '" . $_SESSION["username"] . "'";
 
        mysqli_query($conn, $sql);
        echo "test";

    }

    else{

        $sql = "INSERT INTO users SET username = '".$_SESSION["username"]."', highscore = ".$data[$_SESSION['username']]["highscore"].",time = '".$data[$_SESSION['username']]["joindate"]."'";
        mysqli_query($conn, $sql);
        echo "test";
    }

    mysqli_close($conn);
    

}
header("Location: leaderboard.php");
