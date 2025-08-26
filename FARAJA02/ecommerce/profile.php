<?php
include "config.php";
include "includes/header.php";

// Must be logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Fetch user info
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// Fetch orders
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
?>

<h1>Welcome, <?php echo $user['name']; ?>!</h1>
<p>Email: <?php echo $user['email']; ?></p>

<h2>Your Orders</h2>
<?php if ($orders->num_rows == 0): ?>
    <p>No orders yet.</p>
<?php else: ?>
    <?php while ($o = $orders->fetch_assoc()): ?>
        <div class="order-box">
            <p><b>Order #<?php echo $o['id']; ?></b> - <?php echo $o['status']; ?> - $<?php echo $o['total_price']; ?></p>
            <ul>
                <?php
                $items = $conn->query("SELECT oi.*, p.name 
                                       FROM order_items oi 
                                       JOIN products p ON oi.product_id=p.id 
                                       WHERE oi.order_id=".$o['id']);
                while ($item = $items->fetch_assoc()): ?>
                    <li><?php echo $item['name']; ?> x <?php echo $item['quantity']; ?> ($<?php echo $item['price']; ?> each)</li>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php endwhile; ?>
<?php endif; ?>

<a href="logout.php">Logout</a>

<?php include "includes/footer.php"; ?>
