<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Customer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Successful</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 text-center">
  <div class="alert alert-success shadow-sm">
    <h3>🎉 Order Successful!</h3>
    <p>Thank you, <?php echo $username; ?>. Your order has been placed successfully.</p>
    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
  </div>
</div>
</body>
</html>
