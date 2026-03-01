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
    <title>Admin Dashboard | Best Shoppers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-primary">
        <div class="container d-flex align-items-center">
            <a href="#" class="navbar-brand text-white">Admin Dashboard</a>
            <div class="d-flex align-items-end text-white ms-auto">
                Welcome, <?php echo $_SESSION['username']; ?> |
                <a href="logout.php" class="text-warning ms-2">Log Out</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
      

    </div>

</body>

</html>