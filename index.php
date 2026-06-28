<?php 
session_start();

    if(isset($_SESSION['login'])&& $_SESSION['login'] === true){
        header("location : dasbord.php");
    }else{
        header("location: login.php");
    }
exit();


?>