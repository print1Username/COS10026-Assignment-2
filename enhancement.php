<!DOCTYPE php>

<html lang="en">
    <head>
        <title>Cactus Succulent Kuching</title>
        <meta charset="UTF-8">
        <meta name="author" content="Steve Nge, Kenneth Goh, Wong Xuan Yong, Ivan Hon, Zainab">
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

        <article>
            <h1 class="name_products">Enhancement</h1>
            <div>
                <h1 class="hh">Hover Effect</h1>
                <p class="content">
                    Description:<br>
                    A hover effect is a form of online element improvement that alters the appearance of a web element, such as a button, link, or picture, as the user moves their mouse pointer over it.<br><br>
                    Citation:<br>
                    https://www.w3schools.com/cssref/sel_hover.php
                </p>
                <table class="en_table">
                    <tr>
                    <td>
                    <div>
                        <a href="succulent.php" class="items_browse_product">> Cactus Succulent</a>
                    </div>
                    <div>
                        <a href="pots.php" class="items_browse_product">> Pots</a>
                    </div>
                    <div>
                        <a href="tools.php" class="items_browse_product">> Tools</a>
                    </div>
                    <div>
                        <a href="others.php" class="items_browse_product">> Others</a>
                    </div>
                    </td>
                    </tr>
				</table>
            </div>
            <div>
                <h1 class="hh">Drop Down Menu</h1>
                <p class="content">
                    Description:<br>
                    A hoverable dropdown menu is an upgrade to a simple dropdown menu that makes the menu selections visible when the user hovers over the menu trigger rather than clicking it.<br><br>
                    Citation:<br>
                    https://www.w3schools.com/howto/tryit.asp?filename=tryhow_css_js_dropdown_hover
                </p>
                <div class="en_drop">
                <div class="dropdown">
                    <button class="dropbtn"><a href="product.php" class="link_header">Product</a></button>
                        <div class="dropdown-content">
                            <a href="succulent.php" class="link_button">Cactus</a>
                            <a href="pots.php" class="link_button">Pots</a>
                            <a href="tools.php" class="link_button">Tools</a>
                            <a href="others.php" class="link_button">Others</a>
                        </div>
                </div>
                </div>
            </div>
            <div>
                <h1 class="hh">Video</h1>
                <p class="content">
                    Description:<br>
                    In the past, because there were no established rules for how to display video content on the web and different web browsers supported different technologies, external plug-ins like Flash player were necessary to play videos. However, with the introduction of php5, a standardized way to play video files is now available.<br><br>
                    Citation:<br>
                    https://www.codeproject.com/Articles/654651/20-Interesting-php5-Enhancements
                </p>
                <video width="360" type="video/mp4" class="video" muted autoplay loop>
                    <source src="videos/video.mp4" type="video/mp4">
                </video>
            </div>
            <div>
                <h1 class="hh">Figure</h1>
                <p class="content">
                    Description:<br>
                    php5 provides the 'figure' and 'figcaption' elements that allow for an image to be linked with a caption, making it easier to organize images and their descriptions as a cohesive unit without affecting the overall layout of the document. Although there may not be a significant visual difference, the use of these elements offers a way to semantically categorize the image and its corresponding caption. This ensures that the image and caption are viewed as a single, self-contained entity.<br><br>
                    Citation:<br>
                    https://www.w3schools.com/tags/tryit.asp?filename=tryphp5_figure
                </p>
                <figure class="en_img">
                    <img src="images/ChristmasCactus.jpg" alt="ChristmasCactus" class="en_cactus">
                    <figcaption>
                        <p>Christmas Cactus</p>
                    </figcaption>
                </figure>               
            </div>
        </article>

	<!-- Footer -->
	<footer>
        <?php include('footer.php'); ?>
	</footer>
    </body>
</html>