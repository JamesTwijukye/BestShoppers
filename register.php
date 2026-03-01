<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; 

    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        $error = "Error: Username or email may already exist" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { height: 100vh; }
        .border-right { border-right: 1px solid #dee2e6; }
        .logo-section { display: flex; align-items: center; justify-content: center; }
        .logo-section img { max-width: 200px; }
    </style>
</head>
<body>
<div class="container-fluid register-container">
    <div class="row h-100">
        <!-- Left Section: Logo -->
        <div class="col-md-6 bg-white border-right logo-section">
            <img src="assets/img/logo.png" alt="Best Shoppers Logo">
        </div>

        <!-- Right Section: Register Form -->
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75">
                <h3 class="text-center text-primary mb-4">Create Your Account</h3>
                <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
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
                        <label>Register As</label>
                        <select name="role" class="form-select" required>
                            <option value="" disabled selected>Select role</option>
                            <option value="client">Client</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button class="btn btn-success w-100">Register</button>
                    <p class="mt-3 text-cente
