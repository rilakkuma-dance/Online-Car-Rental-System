<?php
session_start();
$formData = json_decode(file_get_contents('php://input'), true);
$_SESSION['rentedCar'] = $formData;
?>
