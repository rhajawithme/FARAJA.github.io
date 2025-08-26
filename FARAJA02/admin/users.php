<?php
include "includes/header.php";
include "../config.php";

$result = $conn->query("SELECT id, name, email, role FROM users ORDER BY role, name");
?>

<h1>Users</h1>
<table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo ucfirst($row['role']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "includes/footer.php"; ?>
