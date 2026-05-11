<?php
include dirname(__DIR__) . "/auth/authUser.php";
include dirname(__DIR__) . "/database/config.php";

$car_id = $_GET['car_id'] ?? '';

$stmt = $config->prepare("UPDATE cars SET is_booked=0 WHERE id=?");
$stmt->bind_param("i", $car_id);

if ($stmt->execute()) {

    // Delete booking record for THIS user
    $delete_stmt = $config->prepare("DELETE FROM bookings WHERE car_id=? AND user_id=?");
    $delete_stmt->bind_param("ii", $car_id, $user['id']);
    $delete_stmt->execute();

    header("Location: ../cars.php");
    exit();

} else {
    echo "Error: " . $stmt->error;
}
?>