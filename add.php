<?php
include 'db.php';

if(isset($_POST['submit'])){

$sql = "INSERT INTO products(name,category,price,quantity)
VALUES(?,?,?,?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
$_POST['name'],
$_POST['category'],
$_POST['price'],
$_POST['quantity']
]);

header("Location:index.php");
exit;

}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Add Product</h2>

<form method="POST">

<input type="text" name="name" placeholder="Product Name" required>

<input type="text" name="category" placeholder="Category" required>

<input type="number" step="0.01" name="price" placeholder="Price" required>

<input type="number" name="quantity" placeholder="Quantity" required>

<button name="submit">Save</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>