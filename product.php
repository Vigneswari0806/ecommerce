<?php
include "includes/db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Product not found";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($product['name']); ?></title>
    <style>
        .container {
            width: 60%;
            margin: auto;
            text-align: center;
            font-family: Arial;
        }

        img {
            width: 300px;
            height: auto;
            border-radius: 10px;
            margin-top: 20px;
        }

        .price {
            font-size: 22px;
            color: green;
            margin: 10px 0;
        }

        .desc {
            font-size: 16px;
            color: #444;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1><?= htmlspecialchars($product['name']); ?></h1>

    <img src="images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image">

    <div class="price">$<?= $product['price']; ?></div>

    <div class="desc"><?= htmlspecialchars($product['description']); ?></div>

    <a href="#" class="btn">Add to Cart</a>

</div>

</body>
</html>