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
		<!--Navigation Bar-->
		<header>
			<?php include('header.php'); ?>
        </header>
		
		<article class="article_products">

			<section id="product_location">
			<h1 class="name_products">Products</h1>
			
			<section id="cactus_location">
			<p class="title_product">———————————&nbsp <span class="title_product_font">Cactus</span>&nbsp———————————</p>
			<p class="paragraph_product">
				<img src="images/product_cactus1.jpg.png" alt="Barrel Cactus" class="images_product">
				<img src="images/product_cactus2.jpg.png" alt="Christmas Cactus" class="images_product">
				<img src="images/product_cactus3.jpg.png" alt="Fairy Castle Cactus" class="images_product">
				<a href="succulent.php"><img src="images/product_cactusmore.png" alt="more" class="more_product"></a>
				<!---3 cactus and one boxes for "more"-->
			</p>
			</section>

			<section id="pots_location">
			<p class="title_product">———————————&nbsp <span class="title_product_font">Pots</span>&nbsp———————————</p>
			<p class="paragraph_product">
				<img src="images/product_pots1.jpg.png" alt="sitting pot" class="images_product">
				<img src="images/product_pots2.jpg.png" alt="lying pot" class="images_product">
				<img src="images/product_pots3.png" alt="meow pot" class="images_product">
				<a href="pots.php"><img src="images/product_potsmore.png" class="more_product" alt="more"></a>
				<!---3 Pots and one boxes for "more"-->
			</p>
			</section>

			<section id="tools_location">
			<p class="title_product">———————————&nbsp <span class="title_product_font">Tools</span>&nbsp—————————————</p>
			<p class="paragraph_product">
				<img src="images/product_tools1.jpg.png" alt="Rubber Gloves" class="images_product">
				<img src="images/product_tools2.png" alt="Hand Trowel" class="images_product">
				<img src="images/product_tools3.jpeg.png" alt="Spade" class="images_product">
				<a href="tools.php"><img src="images/product_toolsmore.png" class="more_product" alt="more"></a>
				<!---3 Tools and one boxes for "more"-->
			</p>
			</section>

			<section id="others_location">
			<p class="title_product">———————————&nbsp <span class="title_product_font">Others</span>&nbsp———————————</p>
			<p class="paragraph_product">
				<img src="images/product_others1.png" alt="soil" class="images_product">
				<img src="images/product_others2.jpg.png" alt="fertilizer" class="images_product">
				<img src="images/product_others3.jpg.png" alt="lights" class="images_product">
				<a href="others.php"><img src="images/product_othersmore.png" class="more_product" alt="more"></a>
				<!---3 Other:{soil, fertilizer, stones, decor, etc} and one boxes for "more"-->
			</p>
		    </section>
			</section>

		</article>
		
		<footer>
			<?php include('footer.php'); ?>

			<div class="acknow_div">
				<h1 class="acknow">Acknowledgement</h1>
				<br>
				<p class="acknow_link">
					<a href="#product_location" class="acknow_linking">Product</a>
					<a href="#cactus_location" class="acknow_linking">Cactus</a>
					<a href="#pots_location" class="acknow_linking">Pots</a>
					<a href="#tools_location" class="acknow_linking">Tools</a>
					<a href="#others_location" class="acknow_linking">Others</a>
				</p>
		    </div>
        </footer>
	</body>
</html>