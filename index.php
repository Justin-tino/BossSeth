<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
     

    <body style="
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url('images/chrollo.png') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
">
<div id="preloader">
    <img src="images/BACKG.jpg" alt="Loading..." />
</div>
    <h1 style="text-align:center; color:white;">
    Menu by Boss Seth, SheeSh!
    </h1>
    <p style="text-align:center; color:white;">Submitted by: Quintero, Puno, Ofracio</p>


  <div class="Menu">

    <div class="item">
        <img src="images/champoradongampalaya.jpg" alt="">
        <p>Champorado Ampalaya<br><span>PHP 89.99</span></p>
         <form method="post">
        <input type="hidden" name="item_id" value="1">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/hotdoggrahams.jpg" alt="">
        <p>Hotdog Grahams<br><span>PHP 89.99</span></p>
       <form method="post">
        <input type="hidden" name="item_id" value="2">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/kinilawnachocolatepretzels.jpg" alt="">
        <p>Kinilaw na Chocolate Pretzels<br><span>PHP 89.99</span></p>
       <form method="post">
        <input type="hidden" name="item_id" value="3">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/kinilawnapillows.jpg" alt="">
        <p>Kinilaw na Pillows<br><span>PHP 89.99</span></p>
        <form method="post">
        <input type="hidden" name="item_id" value="4">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/kinilawnaputobungbong.jpg" alt="">
        <p>Kinilaw na Puto Bungbong<br><span>PHP 89.99</span></p>
     <form method="post">
        <input type="hidden" name="item_id" value="5">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/matchachickenarozcaldo.jpg" alt="">
        <p>Matcha Chicken Arozcaldo<br><span>PHP 89.99</span></p>
       <form method="post">
        <input type="hidden" name="item_id" value="6">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/tortangbinatog.jpg" alt="">
        <p>Tortang Binatog<br><span>PHP 89.99</span></p>
         <form method="post">
        <input type="hidden" name="item_id" value="7">
        <button type="submit" name="order">Order</button>
    </form>
    </div>

    <div class="item">
        <img src="images/hipongraham.jpg" alt="">
        <p>Hipong Graham<br><span>PHP 89.99</span></p>
        <form method="post">
        <input type="hidden" name="item_id" value="8">
        <button type="submit" name="order">Order</button>
    </form>
    </div>
</div>
<script>
    window.addEventListener("load", function() {
        const preloader = document.getElementById("preloader");

        // Keep preloader for at least 3 seconds
        setTimeout(() => {
            preloader.classList.add("fade-out");

            // Remove after fade-out completes
            setTimeout(() => {
                preloader.style.display = "none";
            }, 1000); // matches CSS fade-out duration
        }, 3000); // 3 seconds
    });
</script>

</body>
</html>


<?php
if (isset($_POST['order'])) {

    $item_id = $_POST['item_id'];
    $item_name = "";

    switch ($item_id) {
        case "1":
            $item_name = "Champorado Ampalaya";
            break;
        case 2:
            $item_name = "Hotdog Grahams";
            break;
        case 3:
            $item_name = "Kinilaw na Chocolate Pretzels";
            break;
        case 4:
            $item_name = "Kinilaw na Pillows";
            break;
        case 5:
            $item_name = "Kinilaw na Puto Bungbong";
            break;
        case 6:
            $item_name = "Matcha Chicken Arozcaldo";
            break;
        case 7:
            $item_name = "Tortang Binatog";
            break;
        case 8:
            $item_name = "Hipong Graham";
            break;
        default:
            $item_name = "Unknown Item";
    }

    echo "<script>alert('Order successful for $item_name!');</script>";
}

?>