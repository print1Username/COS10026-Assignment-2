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

    //sql to create table
    //Script
    $sql = "CREATE TABLE IF NOT EXISTS Customer_Order (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(30) NOT NULL,
        last_name VARCHAR(30) NOT NULL,
        email VARCHAR(100) NOT NULL,
        transportation ENUM('air_transportation', 'sea_transportation', 'land_transportation') NOT NULL,
        payment TEXT,
        promo_code VARCHAR(15) NOT NULL,
        /* Secculants */
        ChristmasCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        FairyCastleCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        StarCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        OldLadyCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        MoonCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        GoldLaceCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        TheOldManCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        HedgehogCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        BeehiveCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        PowderPuffCactus INT(3) UNSIGNED NOT NULL DEFAULT 0,
        /* pots */
        CoirPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        CeramicPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        TerracottaPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        PlasticPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        WoodPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        MetalPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        ConcretePot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        StonePot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        BasketsPot INT(3) UNSIGNED NOT NULL DEFAULT 0,
        /* Tools */
        Gloves INT(3) UNSIGNED NOT NULL DEFAULT 0,
        PruningShears INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Loppers INT(3) UNSIGNED NOT NULL DEFAULT 0,
        GardenFork INT(3) UNSIGNED NOT NULL DEFAULT 0,
        HandTrowel INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Spade INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Rake INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Hoe INT(3) UNSIGNED NOT NULL DEFAULT 0,
        GardenHose INT(3) UNSIGNED NOT NULL DEFAULT 0,
        WateringWand INT(3) UNSIGNED NOT NULL DEFAULT 0,
        /* others */
        Soil INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Fertilizer INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Stone INT(3) UNSIGNED NOT NULL DEFAULT 0,
        Insecticides INT(3) UNSIGNED NOT NULL DEFAULT 0,
        MiniPoolTower INT(3) UNSIGNED NOT NULL DEFAULT 0,
        GardenGate INT(3) UNSIGNED NOT NULL DEFAULT 0,
        GlassTerrarium INT(3) UNSIGNED NOT NULL DEFAULT 0,
        SolarLights INT(3) UNSIGNED NOT NULL DEFAULT 0,
        MushroomDecor INT(3) UNSIGNED NOT NULL DEFAULT 0,
        TeaPot INT(3) UNSIGNED NOT NULL DEFAULT 0
    )";
    
    mysqli_query($conn, $sql);
    mysqli_close($conn);
?>
