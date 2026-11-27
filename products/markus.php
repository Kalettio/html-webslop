<!DOCTYPE html>

<html lang="en">

>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DYLAN</title>
    <link rel="stylesheet" type="text/css" href="../style.css?v=1" />

    <?php
        include "../includes/db.php";
        // Het id uit de link: detail.php?id=2 geeft 2
        $id = $_GET['id'] ?? 0;

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        echo "Je hebt product " . $id . " gekozen.";?>

    <?php include "../php/header.php"; ?>

</head>

<body>
    <div class="productDetailBG">
        <div class="productDetailBox">
            <img src="../images/products/<?php echo$product['image']; ?>" alt="<?php echo$product['name']; ?>">
        </div>

        <div class="productDetailTextDisplay">
            <h2><?php echo$product['name']; ?></h2>
        </div>
    </div>
</body>

</html>