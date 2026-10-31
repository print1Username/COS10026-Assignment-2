<?php

    $email = $_POST["email"];


    if(($_POST['email']) == "admin@gmail.com"){
        header("Location: admin_view.php");
    }else if(($_POST['email']) != "admin@gmail.com"){
        header("Location: customer_view.php");
        session_start();
        $_SESSION['email']=$email;
        $sql = "SELECT * FROM Customer_Order WHERE email = '$email'";
    }

?>