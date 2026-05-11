<?php
include __DIR__ . "/auth/authUser.php";

$all_cars_stmt = $config->prepare("SELECT cars.*, bookings.user_id AS booked_by FROM cars LEFT JOIN bookings ON cars.id = bookings.car_id AND cars.is_booked = 1");
$all_cars_stmt->execute();
$all_cars_response = $all_cars_stmt->get_result();
$cars = $all_cars_response->fetch_all(MYSQLI_ASSOC);


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <main>
        <?php include __DIR__ . "/components/navbar.html"; ?>
        <h1>All Cars</h1>
        <div class="row">

<?php if (count($cars)): ?>

    <?php foreach ($cars as $cars): ?>

        <div class="col-md-3 mb-4"> <!-- smaller width -->
            <div class="card shadow-sm h-100" style="font-size:14px;">

                <!-- Image -->
                <img src="<?php echo $cars['car_image']; ?>" class="card-img-top" >

                <div class="card-body p-2">
                    <h6 class="mb-1">
                        <strong>Model:</strong><?php echo $cars['car_name']; ?></h6>

                    <h6 class="mb-1">
                        <strong>Model:</strong> <?php echo $cars['car_model']; ?>
                    </h6>

                    <h6 class="mb-1">
                        <strong>Color:</strong> <?php echo $cars['car_color']; ?>
                    </h6>

                    <h6 class="mb-1">
                        <strong>No:</strong> <?php echo $cars['car_number']; ?>
                    </h6>
                </div>

                <!-- Buttons -->

                <div class="card-footer p-2">

<?php if (!$cars['is_booked']): ?>

    <!-- NOT BOOKED -->
    <a href="services/book-ride.php?car_id=<?php echo $cars['id']; ?>" 
       class="btn btn-primary w-100">
       Book Ride
    </a>

<?php elseif ($cars['booked_by'] == $user['id']): ?>

    <!-- BOOKED BY CURRENT USER -->
    <a href="services/return_car.php?car_id=<?php echo $cars['id']; ?>" 
       class="btn btn-warning w-100">
       Return Car
    </a>

<?php else: ?>

    <!-- BOOKED BY SOMEONE ELSE -->
    <button class="btn btn-secondary w-100" disabled>
        Booked
    </button>

<?php endif; ?>

</div>
                

            </div>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12">
        <p class="text-center">No cars found.</p>
    </div>

<?php endif; ?>

</div>
    </main>
</body>
</html>