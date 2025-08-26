<?php
include "includes/header.php";
include "../config.php";

$result = $conn->query("
    SELECT orders.id, orders.total_price, orders.status, orders.created_at, users.name AS customer
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
");
?>

<h1>Orders</h1>
<table>
    <tr>
        <th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td>#<?php echo $row['id']; ?></td>
        <td><?php echo $row['customer']; ?></td>
        <td>$<?php echo $row['total_price']; ?></td>
        <td><?php echo ucfirst($row['status']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a href="view_order.php?id=<?php echo $row['id']; ?>">View</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "includes/footer.php"; ?>
