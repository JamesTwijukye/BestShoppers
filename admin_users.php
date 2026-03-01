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
    <title>Admins Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="overflow-hidden">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-primary">
        <div class="container d-flex align-items-center">
            <a href="#" class="navbar-brand text-white">Admins Dashboard</a>
            <div class="d-flex align-items-end text-white ms-auto">
                welcome <?php echo $_SESSION['username']; ?> |
                <a href="logout.php" class="text-warning ms-2">LogOut</a>
            </div>
        </div>
    </nav>

    <div class="d-flex justify-content-center align-items-center p-5 min-vh-100">
        <div class="w-75">
            <h3>MANAGE PRODUCTS</h3>

            <div>
                <a href="add_product.php" class="btn btn-primary mb-3">Add Product</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped shadow-lg text-center">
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
                            echo "
                            <tr>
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
    </div>

</body>

</html>
