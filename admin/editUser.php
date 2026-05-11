<?php
include __DIR__ . "/../database/config.php";

$id = $_GET['id'];

$query = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($config, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['username'];
    $email = $_POST['email'];
    // $password = $_POST['password'];

    $query = "UPDATE users SET username='$name', email='$email' WHERE id='$id'";
    mysqli_query($config, $query);

    header("Location: allUser.php");
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Edit User</h2>

    <form method="POST" class="card p-4 shadow-sm">
        
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="username" 
                   value="<?php echo $user['username']; ?>" 
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" 
                   value="<?php echo $user['email']; ?>" 
                   class="form-control">
        </div>

        <!-- <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="passwprd" 
                   value="<?php echo $user['password']; ?>" 
                   class="form-control">
        </div> -->

        <button name="update" class="btn btn-primary">Update</button>
        <a href="allUser.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>

