<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DYLAN</title>
    <link rel="stylesheet" type="text/css" href="../style.css?<?php echo time(); ?>"/>

    <?php
        include "./includes/db.php";
        // Het id uit de link: detail.php?id=2 geeft 2
        $id = $_GET['id'] ?? 0;

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();?>

    <?php include "./includes/header.php"; ?>

</head>

<body>
    <div class="productDetailBG">
        <div class="productDetailBox">
            <img src="./images/products/<?php echo$product['image']; ?>" alt="<?php echo$product['name']; ?>">
        </div>

        

        

        <div class="productDetailTextDisplay">
            <h3><?php echo$product['name']; ?></h3>
            <p><?php echo$product['description']; ?></p>
        </div>
    </div>

    <div class="productImgSwitch">hey</div>

    <img id="groot" src="../images/products/<?php echo$product['image']; ?>">
</body>

</html>

<script>
    const detailBox = document.getElementById("productDetailBox");
    const clickable = document.querySelectorAll(".tinyThumbnail");

    for (const thumbnail of clickable) {
        thumbnail.addEventListener("click", function () {
            detailBox.src = thumbnail.src;
        });
    }
</script>