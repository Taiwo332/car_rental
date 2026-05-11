<?php
session_start();
include dirname(__DIR__) . "/database/config.php";

if (!isset($_SESSION['isAdmin']) || $_SESSION['isAdmin'] !== TRUE) {
    header("Location: ../dashboard.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM cars WHERE id = '$id'";
    mysqli_query($config, $query);

    header("Location: cars.php");
    exit();
}
?>