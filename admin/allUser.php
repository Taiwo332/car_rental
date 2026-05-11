<?php
session_start();
include  dirname(__DIR__) . "/database/config.php";
if (!isset($_SESSION['isAdmin']) || isset($_SESSION['isAdmin']) !== TRUE) {
    header("Location: ../dashboard.php");
    exit();
}
$user_stmt = $config->prepare("SELECT * FROM users");
$user_stmt->execute();
$user_response = $user_stmt->get_result();
$users = $user_response->fetch_all(MYSQLI_ASSOC);
// print_r($users);

// include __DIR__ . "/../database/config.php";

$query = "SELECT * FROM users";
$result = mysqli_query($config, $query);
// Display the users in a table
// Add an edit and delete button for each user
// The edit button should redirect to an edit user page with the user id as a query parameter
// The delete button should delete the user from the database and redirect back to the all users page
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<style>
    *{
        padding: 0;
        margin:0;
    }
</style>
<body>
    <?php include "../components/admin_nav.html"; ?>
    <h1>Welcome Admin</h1>

    <div class=" mt-5 ">
    <h2 class="mb-4">All Users</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Profile_picture</th>
                <th>Password</th>
                <th>Role</th>
                <th>Created_at</th>
                <th>updated_at</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($user = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['profile_picture']; ?></td>
                <td><?php echo $user['password']; ?></td>
                <td><?php echo $user['role']; ?></td>
                <td><?php echo $user['created_at']; ?></td>
                <td><?php echo $user['updated_at']; ?></td>
                <td>
                    <a href="editUser.php?id=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="deleteUser.php?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm"onclick="return confirm('Delete this user?');"> Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</body>

</html>