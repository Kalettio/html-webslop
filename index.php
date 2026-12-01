<?php
include "includes/db.php";
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DYLAN</title>
    <link rel="stylesheet" type="text/css" href="../style.css?<?php echo time(); ?>"/>
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <div class="splashcont">
        <img src="images/splash/splash01.png" class="active" alt="">
        <img src="images/splash/splash02.png" alt="">
        <img src="images/splash/splash03.png" alt="">
        <img src="images/splash/splash04.png" alt="">
    </div>

    <div>
        <p class="titlepos">Welcome to DYLAN</p>
    </div>

    <div>
        <p class="splashimgtext">25% DYLAN Family discount on all furniture*</p>
    </div>

    <script>
        const images = document.querySelectorAll('.splashcont img');
        let currentIndex = 0;

        setInterval(() => {
            images[currentIndex].classLi st.remove('active');
            currentIndex = (currentIndex + 1) % images.length;
            images[currentIndex].classList.add('active');
        }, 8000);
    </script>

    <div class="productBGHeader">
        <h3>Perfect for a MARKUS Mansion</h3>
    </div>

    <div class="productBG">
        <?php foreach ($products as $product) { ?>
            <div class="productFlexDisplay">
                <a class="productBox" href="./markus.php?id=<?= urlencode($product['id']) ?>">
                    <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">

                    <div class="productDescript">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p><?= htmlspecialchars($product['description']) ?></p>
                        <h2>€<?= htmlspecialchars($product['price']) ?><sup><?= htmlspecialchars($product['subprice']) ?></sup></h2>
                    </div>
                </a>
            </div>
        <?php } ?>
    </div>

</body>
</html>