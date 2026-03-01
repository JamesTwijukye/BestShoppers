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
  <title>Best Shoppers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Best Shoppers</a>
    <div class="d-flex text-white justify-content-center align-items-center">
      Welcome, <?php echo $_SESSION['username']; ?> |
      <a href="logout.php" class="text-white ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4 min-vh-100">

  <!-- Electronics Section -->
  <h3 class="mb-3">Electronics</h3>
  <div class="row mb-5">
    <?php
    $sql = "SELECT * FROM products WHERE category='Electronics'";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
      echo '
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="assets/img/'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'">
          <div class="card-body text-center">
            <h5>'.$row['name'].'</h5>
            <p class="text-success">$'.$row['price'].'</p>
            <a href="order.php?id='.$row['id'].'" class="btn btn-primary">Order Now</a>
          </div>
        </div>
      </div>';
    }
    ?>
  </div>

  <!-- Footwear Section -->
  <h3 class="mb-3">Footwear</h3>
  <div class="row">
    <?php
    $sql = "SELECT * FROM products WHERE category='Footwear'";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
      echo '
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="assets/img/'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'">
          <div class="card-body text-center">
            <h5>'.$row['name'].'</h5>
            <p class="text-success">$'.$row['price'].'</p>
            <a href="order.php?id='.$row['id'].'" class="btn btn-primary">Order Now</a>
          </div>
        </div>
      </div>';
    }
    ?>
  </div>

</div>
</body>
</html>
