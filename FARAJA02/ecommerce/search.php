<?php
include "config.php";
include "includes/header.php";

$search = $_GET['q'] ?? '';
$products = [];

if ($search) {
    $q = $conn->real_escape_string($search);
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%' OR description LIKE '%$q%'");
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<h1>Search Products</h1>

<form method="get" action="search.php">
    <input type="text" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<hr>

<?php if ($search && empty($products)): ?>
    <p>No results found for "<b><?php echo htmlspecialchars($search); ?></b>".</p>
<?php elseif ($search): ?>
    <h2>Results for "<?php echo htmlspecialchars($search); ?>"</h2>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <a href="product.php?id=<?php echo $p['id']; ?>">
                <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>">
                <h3><?php echo $p['name']; ?></h3>
            </a>
            <p>$<?php echo $p['price']; ?></p>
            <a href="cart.php?action=add&id=<?php echo $p['id']; ?>" class="btn">Add to Cart</a>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
