
<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="container-fluid min-vh-100">
          <!-- Products Table -->
        <h3>Manage Products</h3>
        <div class="mb-3">
            <a href="add_product.php" class="btn btn-primary">Add Product</a>
        </div>
        <div class="table-responsive mb-5">
            <table class="table table-bordered table-striped text-center shadow">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM products ORDER BY category, name";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['category']}</td>
                            <td><img src='assets/img/{$row['image']}' width='80'></td>
                            <td>
                                <a href='edit_product.php?id={$row['id']}' class='btn btn-success btn-sm'>Edit</a>
                                <a href='delete_product.php?id={$row['id']}' onclick=\"return confirm('Delete this product?')\" class='btn btn-danger btn-sm'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

       
    </div>
    
</body>
</html>