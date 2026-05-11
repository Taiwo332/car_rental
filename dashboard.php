<?php
// session_start(); 
// include dirname(__DIR__) . "/auth/authUser.php";
include __DIR__ . "/auth/authUser.php";
// if (isset($_SESSION['isAdmin']) && isset($_SESSION['isAdmin']) === TRUE) {
//     header("Location: admin/allUser.php");
//     exit();
// }


if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === TRUE) {
    header("Location: admin/allUser.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Dashboard</title>
</head>

<body>
    <?php include __DIR__ . "/components/navbar.html"; ?>
    <h1>Welcome to your dashboard <?php echo $user['username']; ?></h1>
</body>

</html>