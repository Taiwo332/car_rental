<?php
include  dirname(__DIR__) . "/database/config.php";
session_start();
if (!isset($_SESSION['isAdmin']) || isset($_SESSION['isAdmin']) !== TRUE) {
    header("Location: ../dashboard.php");
    exit();
}
if (isset($_POST['addCar'])) {
    $car_name = $_POST['car_name'];
    $car_model = $_POST['car_model'];
    $car_image = $_POST['car_image'];
    $car_number = $_POST['car_number'];
    $car_color = $_POST['car_color'];
    $booking_price = $_POST['booking_price'];

    $add_car_stmt = $config->prepare("INSERT INTO cars (car_name, car_model,car_image, car_number, car_color, booking_price) VALUES (?, ?, ?, ?, ?,?)");
    $add_car_stmt->bind_param("ssssss", $car_name, $car_model, $car_image, $car_number, $car_color, $booking_price);
    if ($add_car_stmt->execute()) {
        header("Location: ../cars.php?success=Car added successfully");
        exit();
    } else {
        echo "Error: " . $add_car_stmt->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Car</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h3 class="text-center mb-4">Add Car</h3>

                <form action="add_car.php" method="post">

                    <div class="mb-3">
                        <label for="car_name" class="form-label">Car Name</label>
                        <input type="text" id="car_name" name="car_name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="car_model" class="form-label">Car Model</label>
                        <input type="text" id="car_model" name="car_model" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="car_image" class="form-label">Car image</label>
                        <input type="text" id="car_model" name="car_image" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="car_number" class="form-label">Car Number</label>
                        <input type="text" id="car_number" name="car_number" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="car_color" class="form-label">Car Color</label>
                        <input type="text" id="car_color" name="car_color" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="booking_price" class="form-label">Booking Price</label>
                        <input type="text" id="booking_price" name="booking_price" class="form-control">
                    </div>

                    <button name="addCar" type="submit" class="btn btn-primary w-100">
                        Add Car
                    </button>

                </form>
            </div>

        </div>
    </div>

</div>

</body>
</html>