<?php
include 'config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $image = $_FILES['image']['name'];
    $target = "assets/img/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO users (username, email, image, password, role)
                VALUES ('$name', '$email', '$image', '$password', 'client')";

        if ($conn->query($sql)) {
            $success = "User was added successfully!";
        } else {
            $error = "Failed to add user: " . $conn->error;
        }
    } else {
        $error = "Failed to upload image!" . $conn->error;
    }
}
    
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add user | Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-3">

        <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center text-white bg-primary"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center text-white bg-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-center align-items-center">
            <div class="card shadow-sm bg-light p-3 w-50 mt-5">
                <div class="card-body ">
                    <h3 class="text-center text-primary">ADD USER</h3>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary w-75">Add user</button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-center mt-5 ">
                        <a href="admins_dashboard.php" class="btn btn-danger w-50">&larr; Go Back</a>
                    </div>


                </div>
            </div>
        </div>

    </div>
</body>

</html>