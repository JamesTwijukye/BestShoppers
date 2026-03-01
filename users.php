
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
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container-fluid min-vh-100">
        <!-- Users Table -->
        <h3>Manage Users</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center shadow">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_users = "SELECT * FROM users ORDER BY username";
                    $res_users = $conn->query($sql_users);

                    while ($user = $res_users->fetch_assoc()) {
                        echo "<tr>
                            <td>{$user['id']}</td>
                            <td>{$user['username']}</td>
                            <td>{$user['email']}</td>
                            <td>{$user['role']}</td>
                            <td>";
                        if (!empty($user['image'])) {
                            echo "<img src='assets/img/{$user['image']}' width='80'>";
                        } else {
                            echo "No Image";
                        }
                        echo "</td>
                            <td>
                                <a href='edit_user.php?id={$user['id']}' class='btn btn-success btn-sm'>Edit</a>
                                <a href='delete_user.php?id={$user['id']}' onclick=\"return confirm('Delete this user?')\" class='btn btn-danger btn-sm'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>



    </div>

</body>

</html>