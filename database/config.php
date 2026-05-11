<?php
// $config = mysqli_connect("localhost:8111", "root", "", "car_rental");
$config = mysqli_connect("sql.infinityfree.com", "if0_41874678", "jWq9O4MxWEMXI", "if0_41874678_car_rental");

// check if the connection is successful
if (!$config) {
    echo "Connection failed: " . mysqli_connect_error();
}
