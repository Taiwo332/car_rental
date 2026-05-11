<?php
session_start();
include dirname(__DIR__) . "/database/config.php";

// Admin check
if (!isset($_SESSION['isAdmin']) || $_SESSION['isAdmin'] !== TRUE) {
    header("Location: ../dashboard.php");
    exit();
}

// Get ID
$id = $_GET['id'] ?? '';

// ================== FETCH CAR ==================
$stmt = $config->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$car = $result->fetch_assoc();

// ================== UPDATE CAR ==================
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $model = $_POST['model'];
    $color = $_POST['color'];
    $number = $_POST['number'];
    $image = $_POST['image'];

    $update_stmt = $config->prepare("UPDATE cars SET car_name=?, car_model=?, car_color=?, car_number=?, car_image=? WHERE id=?");

    $update_stmt->bind_param("sssssi", $name, $model, $color, $number, $image, $id);
    $update_stmt->execute();

    header("Location: cars.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../components/admin_nav.html"; ?>

<div class="container mt-5">
    <h3 class="mb-4">Edit Car</h3>

    <form method="POST" class="card p-4 shadow">

        <div class="mb-2">
            <label>Car Name</label>
            <input type="text" name="name" 
                   value="<?php echo $car['car_name']; ?>" 
                   class="form-control">
        </div>

        <div class="mb-2">
            <label>Model</label>
            <input type="text" name="model" 
                   value="<?php echo $car['car_model']; ?>" 
                   class="form-control">
        </div>

        <div class="mb-2">
            <label>Color</label>
            <input type="text" name="color" 
                   value="<?php echo $car['car_color']; ?>" 
                   class="form-control">
        </div>

        <div class="mb-2">
            <label>Number</label>
            <input type="text" name="number" 
                   value="<?php echo $car['car_number']; ?>" 
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Image URL</label>
            <input type="text" name="image" 
                   value="<?php echo $car['car_image']; ?>" 
                   class="form-control">
        </div>

        <button name="update" class="btn btn-primary w-100">Update Car</button>
    </form>
</div>

</body>
</html>