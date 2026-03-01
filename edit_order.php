<?php
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = "";
$error = "";

if (!isset($_GET['id'])) {
    echo "The order ID is not found!";
    exit;
}

$order_id = intval($_GET['id']);

$order = $conn->query("SELECT * FROM orders WHERE id = $order_id");
$result = $order->fetch_assoc();

if (!$result) {
    echo "The order does not exist!";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $uid = $_POST['user_id'];
    $pid = $_POST['product_id'];
    $order_date = $_POST['order_date'];

    $order_date_db = date('Y-m-d H:i:s', strtotime($order_date));

    if (
        $uid != $result['user_id'] ||
        $pid != $result['product_id'] ||
        $order_date_db != $result['order_date']
    ) {

        $sql_update = "UPDATE orders 
                       SET user_id='$uid', product_id='$pid', order_date='$order_date_db'
                       WHERE id = $order_id";

        if ($conn->query($sql_update)) {
            $success = "Order details updated successfully";
            $result = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
        } else {
            $error = "Updating order failed: " . $conn->error;
        }
    } else {
        $error = "No changes detected-updating order has failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid min-vh-100 bg-danger d-flex justify-content-center align-items-center ">

    <div class="d-flex flex-column align-items-center w-50 mt-5">

        <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center w-100 ">
                <?= $success ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center w-100">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="bg-warning p-4 mt-5 w-100" style="border-radius: 8px;">
            <h3 class="text-center mb-4">Edit Order Details</h3>
            <form method="POST" action="edit_order.php?id=<?= $order_id ?>">

                <div class="mb-3">
                    <label class="form-label">User ID</label>
                    <input type="number" name="user_id" class="form-control" value="<?= $result['user_id'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product ID</label>
                    <input type="number" name="product_id" class="form-control" value="<?= $result['product_id'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Order Date</label>
                    <input type="datetime-local" name="order_date" class="form-control"
                           value="<?= date('Y-m-d\TH:i', strtotime($result['order_date'])) ?>" required>
                </div>
            <div class="d-flex justify-content-md-center align-items-center">
                <button type="submit" class="btn btn-primary w-75">Update Order</button>

            </div>
            </form>
        </div>
    </div>

</div>
</body>
</html>