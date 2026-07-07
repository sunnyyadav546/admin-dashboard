<!-- sunnyraj870931@gmail.com -->

<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Product Dashboard</h1>

<a class="btn" href="add.php">+ Add Product</a>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Quantity</th>
<th>Action</th>
</tr>

<?php foreach($products as $product): ?>

<tr>

<td><?= htmlspecialchars($product['id']) ?></td>

<td><?= htmlspecialchars($product['name']) ?></td>

<td><?= htmlspecialchars($product['category']) ?></td>

<td><?= htmlspecialchars($product['price']) ?></td>

<td><?= htmlspecialchars($product['quantity']) ?></td>

<td>

<a href="edit.php?id=<?= $product['id'] ?>">Edit</a>

|

<a href="delete.php?id=<?= $product['id'] ?>"
onclick="return confirm('Delete?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>