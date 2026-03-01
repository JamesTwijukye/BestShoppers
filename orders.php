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
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container-fluid min-vh-100">

        <h3>Manage Orders</h3>
        <div class="table-responsive">

            <table class="table table-bordered table-striped shadow bg-light">
                <thead class="table-dark">
                    <th>Order ID</th>
                    <th>user ID</th>
                    <th>Product ID</th>
                    <th>Date</th>
                    <th>Actions</th>

                </thead>

                <tbody>
                    <?php

                    $sql = "SELECT orders.*, 
                          users.username AS user_name, 
                          products.name AS product_name
                   FROM orders
                   LEFT JOIN users ON users.id = orders.user_id
                   LEFT JOIN products ON products.id = orders.product_id
                   ORDER BY orders.id DESC";

                    $result = $conn->query($sql);

                    if (!$result) {
                        echo "The order does not exist !";
                    }
                    while ($row = $result->fetch_assoc()) {

                        echo "<tr> <td>{$row['id']}</td>
                   <td>{$row['user_name']} (ID: {$row['user_id']})</td>
                   <td>{$row['product_name']} (ID: {$row['product_id']})</td>
                   <td>{$row['order_date']}</td>;
                   
                 
                           <td>
                               <a href='edit_order.php?id={$row['id']}' class='btn btn-primary'>Edit</a>
                               <a onclick=\"return confirm('Delete this order?')\" 
                               href='delete_order.php?id={$row['id']}' 
                               class='btn btn-danger'>Delete</a>
                           </td>
                       </tr>";
                    } ?>


                </tbody>
            </table>
        </div>
    </div>


</body>

</html>