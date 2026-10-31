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
?>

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

    <body>

        <header>
			<?php include('header.php'); ?>
        </header>

        <article class="form_view">
            <form action="order_script.php" method="post">
                <h1><label for="email" class="order_word">Input you email see your order:</label></h1>
				<input type="email" name="email" id="email" placeholder="name@domain.com" required="required" class="view_order_email">

                <p>
					<input type="submit" value="View Order">
					<input type="reset" value="Cancel">
				</p>
            </form>
            
        </article>

        <footer>
            <?php include('footer.php'); ?>
        </footer>

    </body>

</html>