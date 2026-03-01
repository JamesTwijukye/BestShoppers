<?php
session_start();
$error = isset($_SESSION['order_error']) ? $_SESSION['order_error'] : "Unknown error.";
unset($_SESSION['order_error']); // Remove the error from session after showing
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Error</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 text-center">
  <div class="alert alert-danger shadow-sm">
    <h3>❌ Order Failed</h3>
    <p><?php echo $error; ?></p>
    <a href="index.php" class="btn btn-primary">Go Back to Shopping</a>
  </div>
</div>
</body>
</html>
