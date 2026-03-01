<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>
    <div class="container-fluid bg-danger min-vh-100">
        <div class="w-100  bg-info d-flex justify-content-center align-items-center " style="height: 25vh;">
            <h3 class="text-danger text-md-center">Admin Dashboard</h3>
        </div>
        <div class="d-flex flex-row w-100 bg-dark " style="height: 75vh;">
            <div class="bg-primary w-50 d-flex justify-content-center align-items-center border border-end-0">
                <img src="assets/img/car.jpg" alt="logo.png">

            </div>
            <div class="bg-warning w-50 d-flex flex-column justify-content-center align-items-center gap-5">
                <a href="orders.php" class="btn btn-primary w-25">Manage Orders &rarr;</a>
                <a href="products.php" class="btn btn-primary w-25">Manage users &rarr;</a>
                <a href="users.php" class="btn btn-primary w-25">Manage Products &rarr;</a>

            </div>
        </div>

    </div>

</body>

</html>