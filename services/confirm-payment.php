<?php
include dirname(__DIR__) . "/auth/authUser.php";
include dirname(__DIR__) . "/database/config.php";

session_start();

if (!isset($_SESSION['car_id']) || !isset($_SESSION['days'])){
    echo "No booking information found";
    exit();
}
$car_id = $_SESSION['car_id'];
$days = $_SESSION['days'];

if($_GET['reference']){
$reference = $_GET['reference'];

$curl = curl_init();
  
  curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/{$reference}",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => array(
      "Authorization: Bearer sk_test_9f705956c4caddc08e0a1ef412d59a5724b9292e",
      "Cache-Control: no-cache",
    ),
  ));
  
  $response = curl_exec($curl);
  $err = curl_error($curl);

  curl_close($curl);
  
  if ($err) {
    echo "cURL Error #:" . $err;
  } else {
    echo $response;
    $data = json_decode($response, true);
    $amount_paid = $data['data']['amount']/100;
    if($data['data']['status'] == 'success'){
    $book_ride_stmt = $config->prepare("INSERT INTO bookings (user_id, car_id, estimated_days_spent, amount_paid) VALUES (?, ?, ?, ?)");
    $book_ride_stmt->bind_param("iiis", $user['id'], $car_id, $days, $amount_paid);
    if ($book_ride_stmt->execute()) {
        $update_car_stmt = $config->prepare("UPDATE cars SET is_booked=1 WHERE id=?");
        $update_car_stmt->bind_param("i", $car_id);
        if ($update_car_stmt->execute()) {
            echo "Car booked successfully!";
        } else {
            echo "Error: " . $update_car_stmt->error;
        }
    }
    }
  }

}else{
    echo "There was a problem verifying the transaction";
}



?>