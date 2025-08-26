<?php
include "config.php";
include "includes/header.php";

if (session_status() == PHP_SESSION_NONE) session_start();

// Must be logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Checkout process
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user']['id'];
    $total = 0;

    // Calculate total
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $res = $conn->query("SELECT price FROM products WHERE id=$pid")->fetch_assoc();
        $total += $res['price'] * $qty;
    }

    // Insert order
    $conn->query("INSERT INTO orders (user_id, total_price) VALUES ($user_id, $total)");
    $order_id = $conn->insert_id;

    // Insert items
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $product = $conn->query("SELECT price FROM products WHERE id=$pid")->fetch_assoc();
        $price = $product['price'];
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $pid, $qty, $price)");

        // Reduce stock
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
    }

    // Clear cart
    $_SESSION['cart'] = [];

    echo "<h2>Order placed successfully!</h2>";
    include "includes/footer.php";
    exit;
}
?>

<h1>Checkout</h1>
<p>Confirm your order:</p>
<form method="post">
    <button type="submit" class="btn">Place Order</button>
</form>

<?php include "includes/footer.php"; ?>
