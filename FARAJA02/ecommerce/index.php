<?php
include "config.php";
include "includes/header.php";

// Fetch featured products (latest 6 for demo)
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
?>

<h1>Welcome to MyShop</h1>
<p>Latest Products</p>

<div class="product-grid">
    <?php while ($p = $products->fetch_assoc()): ?>
    <div class="product-card">
        <a href="product.php?id=<?php echo $p['id']; ?>">
            <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>">
            <h3><?php echo $p['name']; ?></h3>
        </a>
        <p>$<?php echo $p['price']; ?></p>
        <a href="cart.php?action=add&id=<?php echo $p['id']; ?>" class="btn">Add to Cart</a>
    </div>
    <?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>
