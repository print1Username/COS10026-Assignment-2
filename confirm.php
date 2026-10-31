<!DOCTYPE html>
<html lang="en">
<head>
		<title>Cactus Succulent Kuching</title>
		<meta charset="UTF-8">
		<meta name="author" content="Steve Nge, Goh Teng Yong, Wong Xuan Yong, Ivan Hon, Zainab">
        <meta name="description" content="Beautiful Cactus in Kuching"/> 
        <meta name="keywords" content="Succulent, Kuching, Cactus, Kuching"/> 
		<link rel="icon" type="image/png" href="images/logo2.png">
		<link rel="stylesheet" type="text/css" href="style.css">
</head>

<body class="re_con_body">
	<header>
		<?php include('header.php'); ?>
	</header>

	<h1>Cactus Succulent Kuching</h1>
	<h2>Registration Confirmation page</h2>

	
<?php

	$firstname = $lastname = $book = $species = "";
	//checks if process was triggered by a form, 
	//if not display an error message on another file
	
	if (isset ($_POST['first_name']) && isset ($_POST['last_name']) && isset ($_POST['date'])){
		$first_name = $_POST['first_name'];
		$last_name = $_POST['last_name'];
	}
	else {
		header("Location: error.php", true, 301);
	}
?>

<form id="Confirmform" class="elementform">
	
	<fieldset class="element">

		<?php include('calculate.php')?>

		<legend class="elementtitle">Booking Details</legend>
		 <p>Welcome <?php echo $first_name; echo ' '; echo $last_name; ?></p>
		 <p>Age: <?php echo $age; echo ' years old.'?></p>
		 <p>Email: <?php echo $_POST['email']; ?></p>
		 <p>Street Address: <?php echo $_POST['street_address']; ?></p>
		 <p>City: <?php echo $_POST['city']; ?></p>
		 <p>State: <?php echo $_POST['state_name']; ?></p>
		 <p>Postcode: <?php echo $_POST['postcode']; ?></p>
		 <p>Phone Number: <?php echo $_POST['phone_number']; ?></p>
	</fieldset>
</form>

<?php
    //set the servername, username and password
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Kuching";

    //Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    //Check connection
    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }

	//get value from confirm.php
	$first_name = $_POST['first_name'];
	$last_name = $_POST['last_name'];
	$age = $_POST['date'];
	$email = $_POST['email'];
	$street_address = $_POST['street_address'];
	$city = $_POST['city'];
	$state_name = $_POST['state_name'];
	$postcode = $_POST['postcode'];
	$phone_number = $_POST['phone_number'];

	$sql = "INSERT INTO Member(first_name, last_name, age, email, street_address, city, state_name, postcode, phone_number)
			Values('$first_name', '$last_name', '$age', '$email', '$street_address', '$city', '$state_name', '$postcode', '$phone_number')";

    mysqli_query($conn, $sql);
    mysqli_close($conn);
?>

	<footer>
		<?php include('footer.php'); ?>
	</footer>

</body>
</html>