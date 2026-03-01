<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "Product ID is missing!";
    exit;
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM products WHERE id=$id");

if ($result->num_rows == 0) {
    echo "The product is not available!";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Product - Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Product Details</h2>
    <table class="table table-bordered table-striped bg-white shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price ($)</th>
                <th>Image</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo number_format($product['price'], 2); ?></td>
                <td><img src="assets/img/<?php echo $product['image']; ?>" width="100"></td>
                <td><?php echo htmlspecialchars($product['category']); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Edit Product</a>
        <a href="view_product.php" class="btn btn-secondary">Back to Products</a>
    </div>
</div>
</body>
</html>
