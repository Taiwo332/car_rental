<?php
include dirname(__DIR__) . "/auth/authUser.php";
include dirname(__DIR__) . "/database/config.php";
$car_id = $_GET['car_id'];
$car_query = $config->prepare("SELECT * FROM cars WHERE id=?");
$car_query->bind_param("i", $car_id);
$car_query->execute();
$car_response = $car_query->get_result();
if (!$car_response) {
    echo "Error: " . mysqli_error($config);
    exit();
}
$car = $car_response->fetch_assoc();
if (!$car) {
    echo "Car not found";
    exit();
}
if (isset($_POST['book_now'])) {
    $days = $_POST['days'];
    $amount = $car['booking_price'] * $days;
    echo "You have booked a ride for {$car['car_name']} for {$days} days. Total amount: ₦{$amount}";

    session_start();
    $_SESSION['car_id'] = $car_id;
    $_SESSION['days'] = $days;

     $url = "https://api.paystack.co/transaction/initialize";

  $fields = [
    'email' => $user['email'],
    'amount' => $amount * 100,
    'callback_url' => "https://localhost/cars_rental/services/confirm-payment.php",
    'metadata' => ["cancel_action" => "https://your-cancel-url.com"]
  ];

  $fields_string = http_build_query($fields);

  //open connection
  $ch = curl_init();
  
  //set the url, number of POST vars, POST data
  curl_setopt($ch,CURLOPT_URL, $url);
  curl_setopt($ch,CURLOPT_POST, true);
  curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
  curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer sk_test_9f705956c4caddc08e0a1ef412d59a5724b9292e",
    "Cache-Control: no-cache",
  ));
  
  //So that curl_exec returns the contents of the cURL; rather than echoing it
  curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
  
  //execute post
  $result = curl_exec($ch);
  echo $result;
  $data =json_decode($result, true);
  $redirect_url = $data['data']['authorization_url'];
  header("Location: " . $redirect_url);
  exit();

   
} else {
    echo "Error: " . $book_ride_stmt->error;
}

// If a car has been booked, the button should be showing "Booked" for other users and "Return Car" for the user that booked the car.


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <main>
        <form action="" method="POST">
            <h1>Book Ride for <?php echo $car['car_name']; ?></h1>
            <h2>Amount per day: <?php echo $car['booking_price']; ?></h2>
            <h1>How many days are you booking for?</h1>
            <input type="number" name="days">
            <button type="submit" name="book_now">Book Now</button>
        </form>
    </main>
</body>

</html>