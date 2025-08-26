<?php
include "includes/header.php";
include "../config.php";

$result = $conn->query("SELECT * FROM products");
?>

<h1>Products</h1>
<a href="add_product.php" class="btn">Add Product</a>
<table>
    <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>$<?php echo $row['price']; ?></td>
        <td><?php echo $row['stock']; ?></td>
        <td>
            <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> | 
            <a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "includes/footer.php"; ?>
