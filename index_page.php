<?php

include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location :login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index Page|Best Shoppers</title>
</head>

<body class="bg-light">
    <nav>
        <div>
            <a href=""></a>
            <div></div>
        </div>
    </nav>
    <div class="container min-vh-100">
        <div>
            <div><img src="" alt="">
                <div>
                    <h3></h3>
                    <p></p>
                    <a href=""></a>
                </div>
            </div>
        </div>


    </div>
</body>

</html>