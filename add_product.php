<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $target = "assets/img/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')";
        if ($conn->query($sql)) {
            $success = "Product added successfully!";
            header("Location: admin_dashboard.php");
            exit;

        } else {
            $error = "Database error: " . $conn->error;
        }
    } else {
        $error = "Failed to upload image";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light" style="overflow: hidden;">

<div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card shadow" style="max-width: 600px; width: 100%;">
        <div class="card-body">
            <h3 class="text-center text-primary mb-4">Add New Product</h3>

            <?php 
            if (isset($success)) echo "<div class='alert alert-success'>$success</div>";
            if (isset($error)) echo "<div class='alert alert-danger'>$error</div>";
            ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Price ($)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">Add Product</button>
            </form>
        </div>
    </div>
</div>

</body>

</html>
