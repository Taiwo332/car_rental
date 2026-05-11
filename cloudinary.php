<?php

require_once 'vendor/autoload.php';

use Cloudinary\Cloudinary;

$cloudinary = new Cloudinary([
    'cloud' => [
        'cloud_name' => "drbdl0dc6",
        'api_key' => "975858254535948",
        'api_secret' => "3oP_iPZY8e-ANSDN_t1iXF15MIs",
    ],
    'url' =>['secure' => true]
]);


?>