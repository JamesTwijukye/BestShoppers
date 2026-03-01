<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "Product ID is missing!";
    exit;
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM products WHERE id=$id");

if ($result->num_rows == 0) {
    echo "The product is not available !";
    exit;
}

$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "assets/img/" . basename($image);

        if (file_exists("assets/img/" . $product['image'])) {
            unlink("assets/img/" . $product['image']);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $conn->query("UPDATE products SET name='$name', price='$price', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price' WHERE id=$id");
    }

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product - Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow" style="max-width: 500px;">
            <div class="card-body">
                <h3 class="text-center text-primary mb-4">Edit Product</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Price ($)</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Current Image</label><br>
                        <img src="assets/img/<?php echo $product['image']; ?>" width="100">
                    </div>
                    <div class="mb-3">
                        <label>Change Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button class="btn btn-success w-100" type="submit">Update Product</button>
                </form>

            </div>
        </div>
    </div>
</body>

</html>