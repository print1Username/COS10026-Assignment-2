<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="description" content=" Cacti-Succulent Kuching ">
    <meta name="keywords" content="Cactus, Sell">
    <meta name="author" content="Steve Nge, Goh Teng Yong, Wong Xuan Yong, Ivan Hon, Zainab">
    <link rel="icon" type="image/png" href="images/logo2.png">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title> Cacti-Succulent Kuching </title>
</head>

<body class="registration_body">
	<?php include ('connection.php'); ?>
	<?php include ('database.php'); ?>

	<header>
		<?php include('header.php'); ?>
	</header>

	<article class="registration_article">
		<br>
		<br>
		<h1>Customer Registration</h1>
		<br>
		<div class="registration_div">
			<form id="register" method="POST" action="confirm.php" class="registration" novalidate = "novalidate">
				<fieldset class="registration_fieldset">
					<legend>User Information</legend>
					<p class="register_form">
						<label for="first_name">First Name:</label>
						<input type="text" name="first_name" id="first_name" placeholder="Please fill in your first name" required="required" pattern="^[a-zA-Z]+$" maxlength="20">
					</p>

					<p class="register_form">
						<label for="last_name">Last Name:</label>
						<input type="text" name="last_name" id="last_name" placeholder="Please fill in your last name" required="required" pattern="^[a-zA-Z]+$" maxlength="20">
					</p>

					<p class="register_form">
						<label for="age">Date of birth:</label>
						<input type="date" name="date" id="date" required="required">
					</p>

					<p class="register_form">
						<label for="email">Email Address:</label>
						<input type="email" name="email" id="email" placeholder="name@domain.com" required="required">
					</p>
				</fieldset>

				<fieldset class="registration_fieldset">
					<legend>User Address</legend>
					<p class="register_form">
						<label for="street_address">Street Address:</label>
						<input type="text" name="street_address" id="street_address" placeholder="Please fill in you street address" required="required" maxlength="40">
					</p>

					<p class="register_form">
						<label for="city">City/Town:</label>
						<input type="text" name="city" id="city" placeholder="Please fill in your city" required="required" maxlength="20">
					</p>

					<p class="register_form">
						<label for="state">State</label>
						<select name="state_name" id="state_name" required="required">
							<option value="sarawak">Sarawak</option>
							<option value="sabah">Sabah</option>
							<option value="labuan">labuan</option>
							<option value="johor">Johor</option>
							<option value="melaka">Melaka</option>
							<option value="negeri_sembilan">Negeri Sembilan</option>
							<option value="selangor">Selangor</option>
							<option value="pahang">Pahang</option>
							<option value="perak">Perak</option>
							<option value="terengganu">Terengganu</option>
							<option value="kelantan">Kelantan</option>
							<option value="penang">Penang</option>
							<option value="kedah">Kedah</option>
							<option value="perlis">Perlis</option>
						</select>
					</p>

					<p class="register_form">
						<label for="postcode">Postcode</label>
						<input type="text" name="postcode" id="postcode" placeholder="12345" pattern="\d{5}" required="required">
					</p>
				</fieldset>

				<fieldset class="registration_fieldset">
					<legend>User Contact</legend>
					<p class="register_form">
						<label for="phone_number">Phone number:</label>
						<input type="tel" name="phone_number" id="phone_number" placeholder="123-456-6789" required="required" pattern="\d{1,10}>">
					</p>
				</fieldset>
					<p class="registration_submit">
						<input type="submit" value="Submit">
						<input type="reset" value="Reset">
					</p>
			</form>
		</div>
	</article>
	
	<footer>
		<?php include('footer.php'); ?>

	</footer>
	</body>
</html>