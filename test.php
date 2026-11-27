<?php
include "includes/db.php";
$products = $pdo->query("SELECT * FROM products")->fetchAll();
echo "Loaded " . count($products) . " products";