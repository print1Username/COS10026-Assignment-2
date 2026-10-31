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

	<h1>Cactus Succulent Kuching</h1>
	<h2>Order Confirmation page</h2>

	
<?php

	$firstname = $lastname = $book = $species = "";
	//checks if process was triggered by a form, 
	//if not display an error message on another file
	
	if (isset ($_POST['first_name']) && isset ($_POST['last_name'])){
		$first_name = $_POST['first_name'];
		$last_name = $_POST['last_name'];
	}
	else {
		header("Location: error.php", true, 301);
	}
		
?>

<form id="Confirmform">
	
	<fieldset class="element">
		<legend>Booking Details</legend>
		 <p>Welcome <?php echo $first_name; echo ' '; echo $last_name; ?></p>
		 <p>Email: <?php echo $_POST['email']; ?></p>
		 <p>Transportation: <?php echo $_POST['transportation']; ?></p>
		 <p>Payment: <?php echo $_POST['payment']; ?></p>
		 <p>Promo Code: <?php echo $_POST['promo_code']; ?></p>

		 <p><strong>Succulent</strong></p>
		 	<?php
				if(isset($_POST["ChristmasCactus"]) && $_POST["ChristmasCactus"] > 0){
					echo "<p>Christmas Cactus (Quantity::" .$_POST["ChristmasCactus"].")</p>";
				}
				if(isset($_POST["FairyCastleCactus"]) && $_POST["FairyCastleCactus"] > 0){
					echo "<p>Fairy Castle Cactus (Quantity::" .$_POST["FairyCastleCactus"].")</p>";
				}
				if(isset($_POST["StarCactus"]) && $_POST["StarCactus"] > 0){
					echo "<p>Star Cactus (Quantity::" .$_POST["StarCactus"].")</p>";
				}
				if(isset($_POST["OldLadyCactus"]) && $_POST["OldLadyCactus"] > 0){
					echo "<p>Old Lady Cactus (Quantity::" .$_POST["OldLadyCactus"].")</p>";
				}
				if(isset($_POST["MoonCactus"]) && $_POST["MoonCactus"] > 0){
					echo "<p>Moon Cactus (Quantity::" .$_POST["MoonCactus"].")</p>";
				}
				if(isset($_POST["GoldLaceCactus"]) && $_POST["GoldLaceCactus"] > 0){
					echo "<p>Gold Lace Cactus (Quantity::" .$_POST["GoldLaceCactus"].")</p>";
				}
				if(isset($_POST["TheOldManCactus"]) && $_POST["TheOldManCactus"] > 0){
					echo "<p>The Old Man Cactus (Quantity::" .$_POST["TheOldManCactus"].")</p>";
				}
				if(isset($_POST["HedgehogCactus"]) && $_POST["HedgehogCactus"] > 0){
					echo "<p>Hedgehog Cactus (Quantity::" .$_POST["HedgehogCactus"].")</p>";
				}
				if(isset($_POST["BeehiveCactus"]) && $_POST["BeehiveCactus"] > 0){
					echo "<p>Beehive Cactus (Quantity::" .$_POST["BeehiveCactus"].")</p>";
				}
				if(isset($_POST["PowderPuffCactus"]) && $_POST["PowderPuffCactus"] > 0){
					echo "<p>Powder Puff Cactus (Quantity::" .$_POST["PowderPuffCactus"].")</p>";
				}
			?>

		<p><strong>Pots:</strong></p>
			<?php
				if(isset($_POST["CoirPot"]) && $_POST["CoirPot"] > 0){
					echo "<p>Coir Pot (Quantity::" .$_POST["CoirPot"].")</p>";
				}
				if(isset($_POST["CeramicPot"]) && $_POST["CeramicPot"] > 0){
					echo "<p>Ceramic Pot (Quantity::" .$_POST["CeramicPot"].")</p>";
				}
				if(isset($_POST["TerracottaPot"]) && $_POST["TerracottaPot"] > 0){
					echo "<p>Terracotta Pot (Quantity::" .$_POST["TerracottaPot"].")</p>";
				}
				if(isset($_POST["PlasticPot"]) && $_POST["PlasticPot"] > 0){
					echo "<pPlastic Pot (Quantity::" .$_POST["PlasticPot"].")</p>";
				}
				if(isset($_POST["WoodPot"]) && $_POST["WoodPot"] > 0){
					echo "<p>Wood Pot (Quantity::" .$_POST["WoodPot"].")</p>";
				}
				if(isset($_POST["MetalPot"]) && $_POST["MetalPot"] > 0){
					echo "<p>Metal Pot (Quantity::" .$_POST["MetalPot"].")</p>";
				}
				if(isset($_POST["ConcretePot"]) && $_POST["ConcretePot"] > 0){
					echo "<p>Concrete Pot (Quantity::" .$_POST["ConcretePot"].")</p>";
				}
				if(isset($_POST["StonePot"]) && $_POST["StonePot"] > 0){
					echo "<p>Stone Pot (Quantity::" .$_POST["StonePot"].")</p>";
				}
				if(isset($_POST["BasketsPot"]) && $_POST["BasketsPot"] > 0){
					echo "<p>Baskets Pot (Quantity::" .$_POST["BasketsPot"].")</p>";
				}
			?>

		<p><strong>Tools:</strong></p>
			<?php
				if(isset($_POST["Gloves"]) && $_POST["Gloves"] > 0){
					echo "<p>Gloves (Quantity::" .$_POST["Gloves"].")</p>";
				}
				if(isset($_POST["PruningShears"]) && $_POST["PruningShears"] > 0){
					echo "<p>Pruning Shears (Quantity::" .$_POST["PruningShears"].")</p>";
				}
				if(isset($_POST["Loppers"]) && $_POST["Loppers"] > 0){
					echo "<p>Loppers Pot (Quantity::" .$_POST["Loppers"].")</p>";
				}
				if(isset($_POST["GardenFork"]) && $_POST["GardenFork"] > 0){
					echo "<Garden Fork (Quantity::" .$_POST["GardenFork"].")</p>";
				}
				if(isset($_POST["HandTrowel"]) && $_POST["HandTrowel"] > 0){
					echo "<p>Hand Trowel (Quantity::" .$_POST["HandTrowel"].")</p>";
				}
				if(isset($_POST["Spade"]) && $_POST["Spade"] > 0){
					echo "<p>Spade (Quantity::" .$_POST["Spade"].")</p>";
				}
				if(isset($_POST["Rake"]) && $_POST["Rake"] > 0){
					echo "<p>Rake (Quantity::" .$_POST["Rake"].")</p>";
				}
				if(isset($_POST["Hoe"]) && $_POST["Hoe"] > 0){
					echo "<p>Hoe (Quantity::" .$_POST["Hoe"].")</p>";
				}
				if(isset($_POST["GardenHose"]) && $_POST["GardenHose"] > 0){
					echo "<p>Garden ose (Quantity::" .$_POST["GardenHose"].")</p>";
				}
				if(isset($_POST["WateringWand"]) && $_POST["WateringWand"] > 0){
					echo "<p>Watering Wand (Quantity::" .$_POST["WateringWand"].")</p>";
				}
			?>

		<p><strong>Others</strong></p>
			<?php
				if(isset($_POST["Soil"]) && $_POST["Soil"] > 0){
					echo "<p>Soil (Quantity::" .$_POST["Soil"].")</p>";
				}
				if(isset($_POST["Fertilizer"]) && $_POST["Fertilizer"] > 0){
					echo "<p>v (Quantity::" .$_POST["Fertilizer"].")</p>";
				}
				if(isset($_POST["Stone"]) && $_POST["Stone"] > 0){
					echo "<p>Stone (Quantity::" .$_POST["Stone"].")</p>";
				}
				if(isset($_POST["Insecticides"]) && $_POST["Insecticides"] > 0){
					echo "<Insecticides (Quantity::" .$_POST["Insecticides"].")</p>";
				}
				if(isset($_POST["MiniPoolTower"]) && $_POST["MiniPoolTower"] > 0){
					echo "<p>Mini Pool Tower (Quantity::" .$_POST["MiniPoolTower"].")</p>";
				}
				if(isset($_POST["GardenGate"]) && $_POST["GardenGate"] > 0){
					echo "<p>Garden Gate (Quantity::" .$_POST["GardenGate"].")</p>";
				}
				if(isset($_POST["GlassTerrarium"]) && $_POST["GlassTerrarium"] > 0){
					echo "<p>Glass Terrarium (Quantity::" .$_POST["GlassTerrarium"].")</p>";
				}
				if(isset($_POST["SolarLights"]) && $_POST["SolarLights"] > 0){
					echo "<p>Solar Lights (Quantity::" .$_POST["SolarLights"].")</p>";
				}
				if(isset($_POST["MushroomDecor"]) && $_POST["MushroomDecor"] > 0){
					echo "<p>Mushroom Decor (Quantity::" .$_POST["MushroomDecor"].")</p>";
				}
				if(isset($_POST["TeaPot"]) && $_POST["TeaPot"] > 0){
					echo "<p>Tea Pot (Quantity::" .$_POST["TeaPot"].")</p>";
				}
			?>
		 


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
	$email = $_POST['email'];
	$transportation = $_POST['transportation'];
	$payment = $_POST['payment'];
	$promo_code = $_POST['promo_code'];
	$ChristmasCactus = $_POST['ChristmasCactus'];
	$FairyCastleCactus = $_POST['FairyCastleCactus'];
	$StarCactus = $_POST['StarCactus'];
	$OldLadyCactus = $_POST['OldLadyCactus'];
	$MoonCactus = $_POST['MoonCactus'];
	$GoldLaceCactus = $_POST['GoldLaceCactus'];
	$TheOldManCactus = $_POST['TheOldManCactus'];
	$HedgehogCactus = $_POST['HedgehogCactus'];
	$BeehiveCactus = $_POST['BeehiveCactus'];
	$PowderPuffCactus = $_POST['PowderPuffCactus'];
	$CoirPot = $_POST['CoirPot'];
	$CeramicPot = $_POST['CeramicPot'];
	$TerracottaPot = $_POST['TerracottaPot'];
	$PlasticPot = $_POST['PlasticPot'];
	$WoodPot = $_POST['WoodPot'];
	$MetalPot = $_POST['MetalPot'];
	$ConcretePot = $_POST['ConcretePot'];
	$StonePot = $_POST['StonePot'];
	$BasketsPot = $_POST['BasketsPot'];
	$Gloves = $_POST['Gloves'];
	$PruningShears = $_POST['PruningShears'];
	$Loppers = $_POST['Loppers'];
	$GardenFork = $_POST['GardenFork'];
	$HandTrowel = $_POST['HandTrowel'];
	$Spade = $_POST['Spade'];
	$Rake = $_POST['Rake'];
	$Hoe = $_POST['Hoe'];
	$GardenHose = $_POST['GardenHose'];
	$WateringWand = $_POST['WateringWand'];
	$Soil = $_POST['Soil'];
	$Fertilizer = $_POST['Fertilizer'];
	$Stone = $_POST['Stone'];
	$Insecticides = $_POST['Insecticides'];
	$MiniPoolTower = $_POST['MiniPoolTower'];
	$GardenGate = $_POST['GardenGate'];
	$GlassTerrarium = $_POST['GlassTerrarium'];
	$SolarLights = $_POST['SolarLights'];
	$MushroomDecor = $_POST['MushroomDecor'];
	$TeaPot = $_POST['TeaPot'];

	$sql = "INSERT INTO Customer_Order(
		first_name,
		last_name,
		email,
		transportation,
		payment, promo_code,
		ChristmasCactus,
		FairyCastleCactus,
		StarCactus,
		OldLadyCactus,
		MoonCactus,
		GoldLaceCactus,
		TheOldManCactus,
		HedgehogCactus,
		BeehiveCactus,
		PowderPuffCactus,
		CoirPot,
		CeramicPot,
		TerracottaPot,
		PlasticPot,
		WoodPot,
		MetalPot,
		ConcretePot,
		StonePot,
		BasketsPot,
		Gloves,
		PruningShears,
		Loppers,
		GardenFork,
		HandTrowel,
		Spade,
		Rake,
		Hoe,
		GardenHose,
		WateringWand,
		Soil,
		Fertilizer,
		Stone,
		Insecticides,
		MiniPoolTower,
		GardenGate,
		GlassTerrarium,
		SolarLights,
		MushroomDecor,
		TeaPot)
	VALUES (
		'$first_name',
		'$last_name',
		'$email',
		'$transportation',
		'$payment',
		'$promo_code',
		'$ChristmasCactus',
		'$FairyCastleCactus',
		'$StarCactus',
		'$OldLadyCactus',
		'$MoonCactus',
		'$GoldLaceCactus',
		'$TheOldManCactus', 
		'$HedgehogCactus',
		'$BeehiveCactus',
		'$PowderPuffCactus',
		'$CoirPot',
		'$CeramicPot',
		'$TerracottaPot',
		'$PlasticPot',
		'$WoodPot',
		'$MetalPot',
		'$ConcretePot',
		'$StonePot',
		'$BasketsPot',
		'$Gloves',
		'$PruningShears',
		'$Loppers',
		'$GardenFork',
		'$HandTrowel',
		'$Spade',
		'$Rake',
		'$Hoe',
		'$GardenHose',
		'$WateringWand',
		'$Soil',
		'$Fertilizer',
		'$Stone',
		'$Insecticides',
		'$MiniPoolTower',
		'$GardenGate',
		'$GlassTerrarium',
		'$SolarLights',
		'$MushroomDecor',
		'$TeaPot'
		)";

    mysqli_query($conn, $sql);
    mysqli_close($conn);
?>

	<footer>
		<?php include('footer.php'); ?>
	</footer>

</body>
</html>