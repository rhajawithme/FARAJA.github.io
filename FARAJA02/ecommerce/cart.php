<?php
include "config.php";
include "includes/header.php";

if (session_status() == PHP_SESSION_NONE) session_start();

// Initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Add product
if ($_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id]++;
    }
    header("Location: cart.php");
    exit;
}

// Remove product
if ($_GET['action'] == 'remove' && isset($_GET['id'])) {
    unset($_SESSION['cart'][$_GET['id']]);
    header("Location: cart.php");
    exit;
}

// Fetch cart products
$total = 0;
$items = [];
if ($_SESSION['cart']) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $row['qty'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['qty'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>

<h1>Your Cart</h1>
<?php if (empty($items)): ?>
<p>Your cart is empty.</p>
<?php else: ?>
<table>
    <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th></tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?php echo $item['name']; ?></td>
        <td>$<?php echo $item['price']; ?></td>
        <td><?php echo $item['qty']; ?></td>
        <td>$<?php echo $item['subtotal']; ?></td>
        <td><a href="cart.php?action=remove&id=<?php echo $item['id']; ?>">Remove</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><b>Total:</b> $<?php echo $total; ?></p>
<a href="checkout.php" class="btn">Proceed to Checkout</a>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
