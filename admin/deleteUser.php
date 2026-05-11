<?php
include __DIR__ . "/../database/config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($config, "DELETE FROM users WHERE id = '$id'");
    header("Location: allUser.php");
}
?>