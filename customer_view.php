<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cactus Succulent Kuching</title>
    <meta charset="UTF-8">
    <meta name="author" content="Steve Nge, Goh Teng Yong, Wong Xuan Yong, Ivan Hon, Zainab">
    <meta name="description" content="Beautiful Cactus in Kuching" />
    <meta name="keywords" content="Succulent, Kuching, Cactus, Kuching" />
    <link rel="icon" type="image/png" href="images/logo2.png">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <header>
        <?php include('header.php'); ?>
    </header>

    <article>

        ` <h1 class="view_order_h1">Order View</h1>
        <table class="view_order_table">
            <tr>
                <td>Name</td>
                <td>Succulent</td>
                <td>Pots</td>
                <td>Tools</td>
                <td>Others</td>
            </tr>



            <?php
            session_start();
            //set the servername, username and password
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "Kuching";
            $email = $_SESSION["email"];

            //Create connection
            $conn = mysqli_connect($servername, $username, $password, $dbname);

            $sql = "SELECT * FROM Customer_Order WHERE email = '$email'";

            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {

            ?>
                    <tr>
                        <td><?php echo $row["first_name"] . " " .  $row["last_name"]; ?></td>

                        <td>
                            <?php
                            if (isset($row["ChristmasCactus"]) && $row["ChristmasCactus"] > 0) {
                                echo "<p>Christmas Cactus (Quantity::" . $row["ChristmasCactus"] . ")</p>";
                            }
                            if (isset($row["FairyCastleCactus"]) && $row["FairyCastleCactus"] > 0) {
                                echo "<p>Fairy Castle Cactus (Quantity::" . $row["FairyCastleCactus"] . ")</p>";
                            }
                            if (isset($row["StarCactus"]) && $row["StarCactus"] > 0) {
                                echo "<p>Star Cactus (Quantity::" . $row["StarCactus"] . ")</p>";
                            }
                            if (isset($row["OldLadyCactus"]) && $row["OldLadyCactus"] > 0) {
                                echo "<p>Old Lady Cactus (Quantity::" . $row["OldLadyCactus"] . ")</p>";
                            }
                            if (isset($row["MoonCactus"]) && $row["MoonCactus"] > 0) {
                                echo "<p>Moon Cactus (Quantity::" . $row["MoonCactus"] . ")</p>";
                            }
                            if (isset($row["GoldLaceCactus"]) && $row["GoldLaceCactus"] > 0) {
                                echo "<p>Gold Lace Cactus (Quantity::" . $row["GoldLaceCactus"] . ")</p>";
                            }
                            if (isset($row["TheOldManCactus"]) && $row["TheOldManCactus"] > 0) {
                                echo "<p>The Old Man Cactus (Quantity::" . $row["TheOldManCactus"] . ")</p>";
                            }
                            if (isset($row["HedgehogCactus"]) && $row["HedgehogCactus"] > 0) {
                                echo "<p>Hedgehog Cactus (Quantity::" . $row["HedgehogCactus"] . ")</p>";
                            }
                            if (isset($row["BeehiveCactus"]) && $row["BeehiveCactus"] > 0) {
                                echo "<p>Beehive Cactus (Quantity::" . $row["BeehiveCactus"] . ")</p>";
                            }
                            if (isset($row["PowderPuffCactus"]) && $row["PowderPuffCactus"] > 0) {
                                echo "<p>Powder Puff Cactus (Quantity::" . $row["PowderPuffCactus"] . ")</p>";
                            }
                            ?>
                        </td>

                        <td>
                            <?php
                            if (isset($row["CoirPot"]) && $row["CoirPot"] > 0) {
                                echo "<p>Coir Pot (Quantity::" . $row["CoirPot"] . ")</p>";
                            }
                            if (isset($row["CeramicPot"]) && $row["CeramicPot"] > 0) {
                                echo "<p>Ceramic Pot (Quantity::" . $row["CeramicPot"] . ")</p>";
                            }
                            if (isset($row["TerracottaPot"]) && $row["TerracottaPot"] > 0) {
                                echo "<p>Terracotta Pot (Quantity::" . $row["TerracottaPot"] . ")</p>";
                            }
                            if (isset($row["PlasticPot"]) && $row["PlasticPot"] > 0) {
                                echo "<p>Plastic Pot (Quantity::" . $row["PlasticPot"] . ")</p>";
                            }
                            if (isset($row["WoodPot"]) && $row["WoodPot"] > 0) {
                                echo "<p>Wood Pot (Quantity::" . $row["WoodPot"] . ")</p>";
                            }
                            if (isset($row["MetalPot"]) && $row["MetalPot"] > 0) {
                                echo "<p>Metal Pot (Quantity::" . $row["MetalPot"] . ")</p>";
                            }
                            if (isset($row["ConcretePot"]) && $row["ConcretePot"] > 0) {
                                echo "<p>Concrete Pot (Quantity::" . $row["ConcretePot"] . ")</p>";
                            }
                            if (isset($row["StonePot"]) && $row["StonePot"] > 0) {
                                echo "<p>Stone Pot (Quantity::" . $row["StonePot"] . ")</p>";
                            }
                            if (isset($row["BasketsPot"]) && $row["BasketsPot"] > 0) {
                                echo "<p>Baskets Pot (Quantity::" . $row["BasketsPot"] . ")</p>";
                            }
                            ?>
                        </td>

                        <td>
                            <?php
                            if (isset($row["Gloves"]) && $row["Gloves"] > 0) {
                                echo "<p>Gloves (Quantity::" . $row["Gloves"] . ")</p>";
                            }
                            if (isset($row["PruningShears"]) && $row["PruningShears"] > 0) {
                                echo "<p>Pruning Shears (Quantity::" . $row["PruningShears"] . ")</p>";
                            }
                            if (isset($row["Loppers"]) && $row["Loppers"] > 0) {
                                echo "<p>Loppers Pot (Quantity::" . $row["Loppers"] . ")</p>";
                            }
                            if (isset($row["GardenFork"]) && $row["GardenFork"] > 0) {
                                echo "<p>Garden Fork (Quantity::" . $row["GardenFork"] . ")</p>";
                            }
                            if (isset($row["HandTrowel"]) && $row["HandTrowel"] > 0) {
                                echo "<p>Hand Trowel (Quantity::" . $row["HandTrowel"] . ")</p>";
                            }
                            if (isset($row["Spade"]) && $row["Spade"] > 0) {
                                echo "<p>Spade (Quantity::" . $row["Spade"] . ")</p>";
                            }
                            if (isset($row["Rake"]) && $row["Rake"] > 0) {
                                echo "<p>Rake (Quantity::" . $row["Rake"] . ")</p>";
                            }
                            if (isset($row["Hoe"]) && $row["Hoe"] > 0) {
                                echo "<p>Hoe (Quantity::" . $row["Hoe"] . ")</p>";
                            }
                            if (isset($row["GardenHose"]) && $row["GardenHose"] > 0) {
                                echo "<p>Garden ose (Quantity::" . $row["GardenHose"] . ")</p>";
                            }
                            if (isset($row["WateringWand"]) && $row["WateringWand"] > 0) {
                                echo "<p>Watering Wand (Quantity::" . $row["WateringWand"] . ")</p>";
                            }
                            ?>
                        </td>

                        <td>
                            <?php
                            if (isset($row["Soil"]) && $row["Soil"] > 0) {
                                echo "<p>Soil (Quantity::" . $row["Soil"] . ")</p>";
                            }
                            if (isset($row["Fertilizer"]) && $row["Fertilizer"] > 0) {
                                echo "<p>Fertilizer (Quantity::" . $row["Fertilizer"] . ")</p>";
                            }
                            if (isset($row["Stone"]) && $row["Stone"] > 0) {
                                echo "<p>Stone (Quantity::" . $row["Stone"] . ")</p>";
                            }
                            if (isset($row["Insecticides"]) && $row["Insecticides"] > 0) {
                                echo "<p>Insecticides (Quantity::" . $row["Insecticides"] . ")</p>";
                            }
                            if (isset($row["MiniPoolTower"]) && $row["MiniPoolTower"] > 0) {
                                echo "<p>Mini Pool Tower (Quantity::" . $row["MiniPoolTower"] . ")</p>";
                            }
                            if (isset($row["GardenGate"]) && $row["GardenGate"] > 0) {
                                echo "<p>Garden Gate (Quantity::" . $row["GardenGate"] . ")</p>";
                            }
                            if (isset($row["GlassTerrarium"]) && $row["GlassTerrarium"] > 0) {
                                echo "<p>Glass Terrarium (Quantity::" . $row["GlassTerrarium"] . ")</p>";
                            }
                            if (isset($row["SolarLights"]) && $row["SolarLights"] > 0) {
                                echo "<p>Solar Lights (Quantity::" . $row["SolarLights"] . ")</p>";
                            }
                            if (isset($row["MushroomDecor"]) && $row["MushroomDecor"] > 0) {
                                echo "<p>Mushroom Decor (Quantity::" . $row["MushroomDecor"] . ")</p>";
                            }
                            if (isset($row["TeaPot"]) && $row["TeaPot"] > 0) {
                                echo "<p>Tea Pot (Quantity::" . $row["TeaPot"] . ")</p>";
                            }
                            ?>
                        </td>
                    </tr>

            <?php

                }
            } else {
                echo "<tr><td colspan='5' class='zero_result'>0 results</td></tr>";
            }
            mysqli_close($conn);
            ?>
        </table>`
    </article>

    <footer>
        <?php include('footer.php'); ?>
    </footer>

</body>

</html>