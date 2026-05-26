<?php
include "../includes/db.php";

// Get product ID
$id = $_GET['id'];

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Update product
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=? WHERE id=?");
    $stmt->execute([$name, $price, $description, $id]);

    header("Location: manage_products.php");
}
?>

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>
    <input type="number" name="price" value="<?= $product['price'] ?>" required><br><br>
    <textarea name="description" required><?= $product['description'] ?></textarea><br><br>

    <button type="submit" name="update">Update Product</button>
</form>