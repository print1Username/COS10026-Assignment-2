<?php
    //set the servername, username and password
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Kuching";

    //Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    //Check connection
    if (mysqli_connect_errno()) {
        die("Connection failed: " . mysqli_connect_error());
    }
    

    //sql to create table
    //Script
    $sql = "CREATE TABLE IF NOT EXISTS Member (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR (30) NOT NULL,
        last_name VARCHAR(30) NOT NULL,
        age INT(2),
        email VARCHAR(100) NOT NULL,
        street_address VARCHAR(300) NOT NULL,
        city VARCHAR(30) NOT NULL,
        state_name TEXT,
        postcode VARCHAR(15) NOT NULL,
        phone_number VARCHAR(20) NOT NULL
        )";

    mysqli_query($conn, $sql);
    mysqli_close($conn);
?>
