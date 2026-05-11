<?php

require_once 'vendor/autoload.php';

use Carbon\Carbon;

$data = Carbon::now();
echo "Current date and time: " . $data->toDateTimeString() . "\n";
// methods of carbon format
$data->assDays(5);

?>