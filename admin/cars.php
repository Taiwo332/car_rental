<?php
session_start();
include  dirname(__DIR__) . "/database/config.php";
if (!isset($_SESSION['isAdmin']) || $_SESSION['isAdmin'] !== TRUE) {
    header("Location: ../dashboard.php");
    exit();
}

$all_cars_stmt = $config->prepare("SELECT * FROM cars");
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
    <title>All Cars</title>
</head>
<style>
    *{
        padding:0;
        margin:0;
    }
</style>

<body>
    <?php include "../components/admin_nav.html"; ?>
    <div class="d-flex justify-content-between align-items-center">
        <h1>All Cars</h1>
        <a href="add_car.php" class="btn btn-primary">Add Cars</a>
    </div>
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
                <div class="card-footer p-2 d-flex gap-1">
                    <a href="editcar.php?id=<?php echo $cars['id']; ?>" 
                       class="btn btn-warning btn-sm w-50">Edit</a>

                    <a href="deletecar.php?id=<?php echo $cars['id']; ?>" 
                       class="btn btn-danger btn-sm w-50"
                       onclick="return confirm('Delete this car?');">
                       Delete
                    </a>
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


</body>

</html>