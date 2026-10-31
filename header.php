<?php
    echo'
    <table class="table_header">
    <tr>
        <th><a href="index.php"><img src="images/logo.png" alt="Home Logo" class="image_header"></a></th>
        <td>    
            <div class="dropdown">
                <button class="dropbtn"><a href="product.php" class="link_header">Product</a></button>
                    <div class="dropdown-content">
                        <a href="succulent.php" class="link_button">Cactus</a>
                        <a href="pots.php" class="link_button">Pots</a>
                        <a href="tools.php" class="link_button">Tools</a>
                        <a href="others.php" class="link_button">Others</a>
                    </div>
            </div>
        </td>
        <td><a href="registration.php" class="link_header">Registration</a></td>
        <td><a href="order.php" class="link_header">Order</a></td>
        <td>
            <div class="dropdown">
            <button class="dropbtn"><a href="aboutus.php" class="link_header">Group</a></button>
                <div class="dropdown-content">
                    <a href="profile_1.php" class="link_button">XuanYong</a>
                    <a href="profile_2.php" class="link_button">Zainab</a>
                    <a href="profile_3.php" class="link_button">Steve</a>
                    <a href="profile_4.php" class="link_button">TengYong</a>
                    <a href="profile_5.php" class="link_button">Ivan</a>
                </div>
            </div>
        </td>

        <td><a href="enhancement.php" class="link_header">Enhancement</a></td>
        <td><a href="form_view.php" class="link_header">View Order</a></td>
    </tr>
</table>

    ';
?>