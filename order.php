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
		<?php include ('connection.php'); ?>
		<?php include ('database_order.php'); ?>
		<header>
			<?php include('header.php'); ?>
        </header>
		
		<article class="order_article">
			<h1 class="order_h1">Place Your Order</h1>
			<div class="order_div">
				<form action="confirm_order.php" method="post" id="order" class="order_form">
					<br>
					<p>
						<label for="first_name" class="order_word">First Name:</label>
						<input type="text" name="first_name" id="first_name" placeholder="Please fill in your first name" required="required" pattern="^[a-zA-Z]+$" maxlength="20">
					</p>

					<p>
						<label for="last_name" class="order_word">Last Name:</label>
						<input type="text" name="last_name" id="last_name" placeholder="Please fill in your last name" required="required" pattern="^[a-zA-Z]+$" maxlength="20">
					</p>

					<p>
						<label for="email" class="order_word">Email Address:</label>
						<input type="email" name="email" id="email" placeholder="name@domain.com" required="required">
					</p>

					<p class="order_word">Product:</p>

					<p>Succulent</p>
					<p>
						<label for="ChristmasCactus" class="order_word2">Christmas Cactus</label>
						<input type="number" id="ChristmasCactus" name="ChristmasCactus" value="ChristmasCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="FairyCastleCactus" class="order_word2">Fairy Castle Cactus</label>
						<input type="number" id="FairyCastleCactus" name="FairyCastleCactus" value="FairyCastleCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="StarCactus" class="order_word2">Star Cactus</label>
						<input type="number" id="StarCactus" name="StarCactus" value="StarCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="OldLadyCactus" class="order_word2">Old Lady Cactus</label>
						<input type="number" id="OldLadyCactus" name="OldLadyCactus" value="OldLadyCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="MoonCactus" class="order_word2">Moon Cactus</label>
						<input type="number" id="MoonCactus" name="MoonCactus" value="MoonCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="GoldLaceCactus" class="order_word2">Gold Lace Cactus</label>
						<input type="number" id="GoldLaceCactus" name="GoldLaceCactus" value="GoldLaceCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="TheOldManCactus" class="order_word2">The Old Man Cactus</label>
						<input type="number" id="TheOldManCactus" name="TheOldManCactus" value="TheOldManCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="HedgehogCactus" class="order_word2">Hedgehog Cactus</label>
						<input type="number" id="HedgehogCactus" name="HedgehogCactus" value="HedgehogCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="BeehiveCactus" class="order_word2">Beehive Cactus</label>
						<input type="number" id="BeehiveCactus" name="BeehiveCactus" value="BeehiveCactus" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="PowderPuffCactus" class="order_word2">Powder Puff Cactus</label>
						<input type="number" id="PowderPuffCactus" name="PowderPuffCactus" value="PowderPuffCactus" min="0" max="999" value="0" class="quantity-input">
					</p>

					<p>Pots</p>
					<p>
						<label for="CoirPot" class="order_word2">Coir Pot</label>
						<input type="number" id="CoirPot" name="CoirPot" value="CoirPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="CeramicPot" class="order_word2">Ceramic Pot</label>
						<input type="number" id="CeramicPot" name="CeramicPot" value="CeramicPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="TerracottaPot" class="order_word2">Terracotta Pot</label>
						<input type="number" id="TerracottaPot" name="TerracottaPot" value="TerracottaPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="PlasticPot" class="order_word2">Plastic Pot</label>
						<input type="number" id="PlasticPot" name="PlasticPot" value="PlasticPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="WoodPot" class="order_word2">Wood Pot</label>
						<input type="number" id="WoodPot" name="WoodPot" value="WoodPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="MetalPot" class="order_word2">Metal Pot</label>
						<input type="number" id="MetalPot" name="MetalPot" value="MetalPot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="ConcretePot" class="order_word2">Concrete Pot</label>
						<input type="number" id="ConcretePot" name="ConcretePot" value="ConcretePot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="StonePot" class="order_word2">Stone Pot</label>
						<input type="number" id="StonePot" name="StonePot" value="StonePot" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="BasketsPot" class="order_word2">Baskets Pot</label>
						<input type="number" id="BasketsPot" name="BasketsPot" value="BasketsPot" min="0" max="999" value="0" class="quantity-input">
					</p>

					<p>Tools</p>
					<p>
						<label for="Gloves" class="order_word2">Gloves</label>
						<input type="number" id="Gloves" name="Gloves" value="Gloves" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="PruningShears" class="order_word2">PruningShears</label>
						<input type="number" id="PruningShears" name="PruningShears" value="PruningShears" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Loppers" class="order_word2">Loppers</label>
						<input type="number" id="Loppers" name="Loppers" value="Loppers" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="GardenFork" class="order_word2">Garden Fork</label>
						<input type="number" id="GardenFork" name="GardenFork" value="GardenFork" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="HandTrowel" class="order_word2">Hand Trowel</label>
						<input type="number" id="HandTrowel" name="HandTrowel" value="HandTrowel" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Spade" class="order_word2">Spade</label>
						<input type="number" id="Spade" name="Spade" value="Spade" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Rake" class="order_word2">Rake</label>
						<input type="number" id="Rake" name="Rake" value="Rake" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Hoe" class="order_word2">Hoe</label>
						<input type="number" id="Hoe" name="Hoe" value="Hoe" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="GardenHose" class="order_word2">Garden Hose</label>
						<input type="number" id="GardenHose" name="GardenHose" value="GardenHose" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="WateringWand" class="order_word2">Watering Wand</label>
						<input type="number" id="WateringWand" name="WateringWand" value="WateringWand" min="0" max="999" value="0" class="quantity-input">
					</p>

					<p>Others</p>
					<p>
						<label for="Soil" class="order_word2">Soil</label>
						<input type="number" id="Soil" name="Soil" value="Soil" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Fertilizer" class="order_word2">Fertilizer</label>
						<input type="number" id="Fertilizer" name="Fertilizer" value="Fertilizer" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Stone" class="order_word2">Stone</label>
						<input type="number" id="Stone" name="Stone" value="Stone" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="Insecticides" class="order_word2">Insecticides</label>
						<input type="number" id="Insecticides" name="Insecticides" value="Insecticides" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="MiniPoolTower" class="order_word2">Mini Pool Tower</label>
						<input type="number" id="MiniPoolTower" name="MiniPoolTower" value="MiniPoolTower" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="GardenGate" class="order_word2">Garden Gate</label>
						<input type="number" id="GardenGate" name="GardenGate" value="GardenGate" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="GlassTerrarium" class="order_word2">Glass Terrarium</label>
						<input type="number" id="GlassTerrarium" name="GlassTerrarium" value="GlassTerrarium" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="SolarLights" class="order_word2">Solar Lights</label>
						<input type="number" id="SolarLights" name="SolarLights" value="SolarLights" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="MushroomDecor" class="order_word2">Mushroom Decor</label>
						<input type="number" id="MushroomDecor" name="MushroomDecor" value="MushroomDecor" min="0" max="999" value="0" class="quantity-input">
					</p>
					<p>
						<label for="TeaPot" class="order_word2">Tea Pot</label>
						<input type="number" id="TeaPot" name="TeaPot" value="TeaPot" min="0" max="999" value="0" class="quantity-input">
					</p>

					<!--Delivery Mode-->
					<p class="order_word">Delivery Mode:</p>
						<input type="radio" id="air_transportation" name="transportation" value="Air_Transportation" checked="checked">
						<label for="air_transportation" class="order_word2">Air Transportation</label>

						<input type="radio" id="sea_transportation" name="transportation" value="Sea_Transportation">
						<label for="sea_transportation" class="order_word2">Sea Transportation</label>

						<input type="radio" id="land_transportation" name="transportation" value="Land_Transportation">
						<label for="land_transportation" class="order_word2">Land Transportation</label>

					<!-- Payment Method-->
					<p>
						<label for="payment" class="order_word">Payment Mode:</label>
						<select id="payment" name="payment">
							<option value="credit_card">Credit Card</option>
							<option value="debit_card">Debit Card</option>
							<option value="paypal">Paypal</option>
						</select>
					</p>

					<!--promo code-->
					<p>
						<label for="promo_code" class="order_word">Promo code:</label>
						<input type="text" name="promo_code" id="promo_code" placeholder="Please fill in your promo code" pattern="^[a-zA-Z]+$" maxlength="10">
					</p>

					<!--Price-->

					<p class="order_word">
						Total Price:
					</p>

					<p>
						<input type="submit" value="Submit Order">
						<input type="reset" value="Cancel">
					</p>
				</form>
			</div>
		</article>
		
		<footer>
			<?php include('footer.php'); ?>
        </footer>
		
	</body>
</html>