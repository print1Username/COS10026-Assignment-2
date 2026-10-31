<?php  
    $servername = "localhost";
    $username = "Customer";
    $password = "";
    $dbname = "Cacti_Secullent_Kuching";

    //create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    //check connection

    if(!$conn){
        die("Connection failed: ". mysqli_connect_error());
    }
    $first_name = $last_name = $age = $email = $street_address = $city = $state = $postcode = $phone_number = "";

    if(isset($_POST)){
        $first_name = $_POST['first_name']; 
        $last_name = $_POST['last_name'];
        $age = $_POST['age'];
        $email = $_POST['email'];
        $street_address = $_POST['street_address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $postcode = $_POST['postcode'];
        $phone_number = $_POST['phone_number'];
    }
    $sql = "INSERT INTO RE_CUSTOMER (first_name, last_name, age, email, street_address, city, state, postcode, phone_number) 
        VALUES ('$first_name', '$last_name', '$age', '$email', '$street_address', '$city', '$state', '$postcode', '$phone_number')";

// execute the SQL statement and check for errors
if (mysqli_query($conn, $sql)) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// close database connection
mysqli_close($conn);
?>