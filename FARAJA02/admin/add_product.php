<?php
include "includes/header.php";
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $conn->query("INSERT INTO products (name, description, price, stock, image) 
                  VALUES ('$name','$desc','$price','$stock','$image')");
    header("Location: products.php");
    exit;
}
?>

<h1>Add Product</h1>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br>
    <input type="number" name="stock" placeholder="Stock" required><br>
    <input type="file" name="image" required><br>
    <button type="submit" class="btn">Add Product</button>
</form>

<?php include "includes/footer.php"; ?>
