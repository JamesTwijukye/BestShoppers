<?php
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = "";
$error = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("User ID does not exist.");
}

$user_id = intval($_GET['id']);
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
if (!$user) {
    die("User not found!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password_input = $_POST['password'];

    $password = !empty($password_input) ? password_hash($password_input, PASSWORD_DEFAULT) : $user['password'];

    $image = $user['image'];
    if (!empty($_FILES['image']['name'])) {
        $new_image = basename($_FILES['image']['name']);
        $target = "assets/img/" . $new_image;

        if (!empty($user['image']) && file_exists("assets/img/" . $user['image'])) {
            unlink("assets/img/" . $user['image']);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $new_image;
    }

    if (
        $username != $user['username'] ||
        $email != $user['email'] ||
        $password != $user['password'] ||
        $image != $user['image']
    ) {
        $sql = "UPDATE users SET 
                    username='$username',
                    email='$email',
                    password='$password',
                    image='$image'
                WHERE id=$user_id";

        if ($conn->query($sql)) {
            $success = "User details updated successfully.";
            $user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
        } else {
            $error = "Failed to update user details: " . $conn->error;
        }
    } else {
        $error = "No changes detected, user not updated.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User | Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Edit User</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                        </div>
                        <div class="mb-3">
                            <label>Profile Image</label><br>
                            <?php if(!empty($user['image'])): ?>
                                <img src="assets/img/<?= $user['image'] ?>" width="100" class="mb-2"><br>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                        <a href="admins_dashboard.php" class="btn btn-secondary w-100 mt-2">&larr; Go Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
