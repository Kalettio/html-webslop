<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DYLAN</title>
    <link rel="stylesheet" href="style.css">
    <?php
    include "includes/db.php";
    $products = $pdo->query("SELECT * FROM products")->fetchAll();?>

    <?php include "php/header.php"; ?>
</head>

<body>
    <div class="splashcont">
        <img src="images/splash01.png" class="active">
        <img src="images/splash02.png">
        <img src="images/splash03.png">
        <img src="images/splash04.png">
    </div>

    <div>
        <p class="titlepos">Welcome to DYLAN</p>
    </div>

    <div>
        <p class="splashimgtext">25% DYLAN Family discount on all furniture*</p>
    </div>

    <script>
        const images = document.querySelectorAll('.splashcont img');
        // finds every img element in the container and lists em

        let currentIndex = 0;
        // just a counter really

        setInterval(() => {
            images[currentIndex].classList.remove('active');
            currentIndex = (currentIndex + 1) % images.length;
            images[currentIndex].classList.add('active');
        }, 8000);
            // cycles thru the images adding the active class deciding which img to show
            // it loops back when the amount of images is final image + 1 
            // (so if you have 3 images itll go 0, 1, 2, 0.. before it reaches 4)
            // it does so every 4000ms
    </script>

    <div class="productBGHeader">
        <h3>Perfect for a MARKUS Mansion</h3>
    </div>

    <div class="productBG">
        <?php foreach ($products as $product) { ?>
                <div class="productFlexDisplay" href="./products/markus.php?id=<?php echo $product['id']; ?>">
                        <a class="productBox" href="./products/markus.php?id=<?php echo $product['id']; ?>">
                            <img src="images/products/<?php echo $product['image']; ?>">
                            <div class="productDescript">
                                <h3><?php echo $product['name']; ?></h3>
                                <p><?php echo $product['description']; ?></p>
                                <h2>€<?php echo $product['price']; ?><sup><?php echo $product['subprice']; ?></sup></h2>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>



</body>
</html>