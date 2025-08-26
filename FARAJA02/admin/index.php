<?php include "includes/header.php"; ?>
<h1>Welcome, <?php echo $_SESSION['admin']['name']; ?></h1>
<p>Here’s a quick overview of your shop:</p>

<ul>
    <li><a href="products.php">Manage Products</a></li>
    <li><a href="orders.php">Manage Orders</a></li>
    <li><a href="users.php">Manage Users</a></li>
</ul>

<?php include "includes/footer.php"; ?>
