<?php
include "config.php";
include "includes/header.php";

$id = $_GET['id'] ?? 0;
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (!$product) {
    echo "<p>Product not found!</p>";
    include "includes/footer.php";
    exit;
}
?>

<h1><?php echo $product['name']; ?></h1>
<img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
<p><?php echo $product['description']; ?></p>
<p><b>Price:</b> $<?php echo $product['price']; ?></p>
<p><b>Stock:</b> <?php echo $product['stock']; ?></p>

<a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn">Add to Cart</a>

<?php include "includes/footer.php"; ?>
