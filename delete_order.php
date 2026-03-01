<?php

include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = "";
$error = "";

if (!isset($_GET['id'])) {
    die("The order ID doesnt exist");
}

$order_id = $_GET['id'];
$sql = "SELECT * from orders where id = '$order_id'";
$order = $conn->query($sql)->fetch_assoc();
if (!$order) {
    die("The order to delete does not exist");
}


if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $sql = "DELETE from orders where id = '$order_id'";
    if ($conn->query($sql)) {
        $success = "The order was deleted successfully";
    } else {
        $error = "Deleting the order has failed !";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete-Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container-fluid bg-warning min-vh-100 d-flex justify-content-center align-items-center ">

        <div class=" w-50 d-flex flex-column justify-content-center align-items-center">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success text-white text-center bg-primary">
                    <?= $success ?>
                </div>

            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-white text-center bg-danger">
                    <?= $error ?>
                </div>

            <?php endif; ?>

            <h3 class="text-center text-primary mb-5">DELETE ORDER</h3>
            <div class="w-100 bg-danger d-flex flex-column justify-content-center align-items-center" style="height: 60vh;">
                <form method="POST" action="delete_order.php?id=<?php echo $order['id'] ?>">
                    <div class="row mb-3">
                        <label class="col-sm-3">UserID</label>
                        <div class="col-sm-9">
                            <input type="number" name="user_id" placeholder="userID" class="form-control" value="<?= $order['user_id'] ?>" required>

                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3">ProductID</label>
                        <div class="col-sm-9">
                            <input type="number" name="product_id" placeholder="ProductID" class="form-control" value="<?= $order['product_id'] ?>" required>

                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3">Orderdate</label>
                        <div class="col-sm-9">
                            <input type="date" name="order_date" placeholder="Order date" class="form-control" required value=<?php echo date('Y-m-d', strtotime($order['order_date'])); ?>
                                required>

                        </div>
                    </div>


                    <div class="w-75 d-flex flex-row justify-content-between align-items-center">
                        <a href="orders.php" class="btn btn-primary">cancel</a>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>

                </form>
                <div class="mt-5">
                    <a href="orders.php" class="btn btn-primary">Back to Orders &rarr;</a>

                </div>


            </div>
        </div>
    </div>

</body>

</html>