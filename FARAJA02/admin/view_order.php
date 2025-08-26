<?php
include "includes/header.php";
include "../config.php";

$id = $_GET['id'] ?? 0;

$order = $conn->query("
    SELECT orders.*, users.name AS customer, users.email
    FROM orders
    JOIN users ON orders.user_id = users.id
    WHERE orders.id = $id
")->fetch_assoc();

$items = $conn->query("
    SELECT order_items.*, products.name 
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $id
");
?>

<h1>Order #<?php echo $order['id']; ?></h1>
<p><b>Customer:</b> <?php echo $order['customer']; ?> (<?php echo $order['email']; ?>)</p>
<p><b>Status:</b> <?php echo ucfirst($order['status']); ?></p>
<p><b>Total:</b> $<?php echo $order['total_price']; ?></p>
<p><b>Date:</b> <?php echo $order['created_at']; ?></p>

<h2>Items</h2>
<table>
    <tr><th>Product</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr>
    <?php while ($item = $items->fetch_assoc()): ?>
    <tr>
        <td><?php echo $item['name']; ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td>$<?php echo $item['price']; ?></td>
        <td>$<?php echo $item['price'] * $item['quantity']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<form method="post" action="update_order.php?id=<?php echo $order['id']; ?>">
    <label>Update Status:</label>
    <select name="status">
        <option value="pending" <?php if ($order['status']=='pending') echo 'selected'; ?>>Pending</option>
        <option value="shipped" <?php if ($order['status']=='shipped') echo 'selected'; ?>>Shipped</option>
        <option value="delivered" <?php if ($order['status']=='delivered') echo 'selected'; ?>>Delivered</option>
    </select>
    <button type="submit" class="btn">Update</button>
</form>

<?php include "includes/footer.php"; ?>
