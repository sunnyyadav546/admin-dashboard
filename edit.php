<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){

$sql = "UPDATE products
SET name=?,category=?,price=?,quantity=?
WHERE id=?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
$_POST['name'],
$_POST['category'],
$_POST['price'],
$_POST['quantity'],
$id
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

<h2>Edit Product</h2>

<form method="POST">

<input
type="text"
name="name"
value="<?= htmlspecialchars($product['name']) ?>"
required>

<input
type="text"
name="category"
value="<?= htmlspecialchars($product['category']) ?>"
required>

<input
type="number"
step="0.01"
name="price"
value="<?= htmlspecialchars($product['price']) ?>"
required>

<input
type="number"
name="quantity"
value="<?= htmlspecialchars($product['quantity']) ?>"
required>

<button name="update">Update</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>