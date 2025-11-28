<?php

$carModel = $_POST['carModel'];

$jsonData = file_get_contents('cars.json');

$cars = json_decode($jsonData, true);

$available = false;

foreach ($cars as $car) {
    if ($car['model'] === $carModel) {
        if ($car['availability'] === 'Yes') {
            $available = true;
        }
        break; 
    }
}

$response = array('available' => $available);

header('Content-Type: application/json');
echo json_encode($response);

?>
