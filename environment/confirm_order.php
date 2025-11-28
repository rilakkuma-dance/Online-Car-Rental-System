<?php

session_start(); // Start the session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read JSON data from the file
    $jsonFile = 'cars.json';
    $jsonData = file_get_contents($jsonFile);
    $cars = json_decode($jsonData, true);

    $carBrand = $_POST['carBrand'];
    $carModel = $_POST['carModel'];
    $quantity = (int)$_POST['quantity'];

    // Update the quantity for the specified car model and brand
    foreach ($cars as &$car) {
        if ($car['model'] == $carModel && $car['brand'] == $carBrand) {
            $car['quantity'] = $quantity;
            break;
        }
    }

    // Save the updated JSON data back to the file
    file_put_contents($jsonFile, json_encode($cars, JSON_PRETTY_PRINT));
}

 $user = 'maru1004';
    $pass = 'maru1004';
    $db = 'orders';

    // Connect to the database
    $conn = new mysqli('awseb-e-ugbm6s3pmq-stack-awsebrdsdatabase-atshmxr2rnh3.ci9nb7pi66bb.us-east-1.rds.amazonaws.com', $user, $pass, $db) or die("Unable to connect");

// Retrieve order ID from URL parameter
if(isset($_GET['order_id']) && is_numeric($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Update the status of the order to confirmed
    $sql = "UPDATE orders SET status = 'confirmed' WHERE order_id = $orderId";

    if ($conn->query($sql) === TRUE) {
        echo "";
    } else {
        echo "" . $conn->error;
    }
} else {
    echo "";
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservation Confirmation</title>
</head>

<!DOCTYPE html>
<html>
<head>
    <title>Online Car Rental</title>
</head>

<style>
    .hidden {
    display: none;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: antiquewhite;
        margin: 0;
        padding: 0;
    }

    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between; 
        padding: 10px 20px; 
    }

    .logo img {
    width: 100px;
    height: 100px;
    }

    .categories {
    display: flex;
    align-items: center;
    border-radius: 5px; 
    padding: 5px; 
    }

    .categories h2 {
    margin: 0; 
    margin-right: 10px;
    color: white;
    cursor: pointer;
    padding: 6px 10px; 
    border-radius: 5px;
    background-color: orange; 
    font-size: 20px; 
    width: auto; 
    }

    .categories h2:hover {
        background-color: gray;
    }

    .categories ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        display: none; 
    }

    .categories .category:hover {
        background-color: gray;
    }

    .categories ul.show {
        display: flex; 
    }

    .categories .category, .categories .subcategory {
    padding: 8px 12px; 
    margin-right: 10px; 
    background-color: #f0f0f0;
    border-radius: 5px;
    cursor: pointer;
    }


    .categories .category {
        background-color: #f0f0f0; 
        border: 1px solid #ccc; 
    }

    .categories .subcategory {
    padding: 5px 8px;
    margin-right: 5px; 
    background-color: #ccc;
    border: 1px solid #ccc; 
    border-radius: 5px; 
    font-size: 12px;
    }

    .categories .subcategory:hover {
        background-color: gray;
    }


    .search-bar {
    display: flex;
    align-items: center;
    border-radius: 5px; 
    padding: 5px;
    }

    .search-bar input[type="text"] {
        padding: 8px;
        margin-right: 10px;
        border: none; 
        border-radius: 5px;
    }

    .search-bar input[type="submit"] {
        background-color: orange;
        color: white;
        cursor: pointer;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
    }

    .search-bar input[type="submit"]:hover {
        background-color: #ffa500;
    }

    .search-bar input[type="submit"]:hover {
        background-color: gray;
    }

    .shopping-cart img {
        width: 50px;
        height: 50px;
    } 

    #car-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }

    .car-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px;
        width: 250px;
        text-align: center;
        background-color: white;
    }

    .car-card img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        max-height: 150px;
    }

    .car-details {
        margin-top: 10px;
    }

    .car-card:hover {
        background-color: #ccc;
    }

    button[name="backHome"] {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: orange;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

    button[name="backHome"]:hover {
        background-color: gray;
    }

    .item-list {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

    .close:hover,
    .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
    }

</style>

<body>
<header>
    <div class="navbar">
        <div class="logo">
            <a href="main.php">
                <img src="logo.png" alt="logo" height="100px" width="100px">
            </a>
        </div>
    </div>
</header>

    <div class="item-list">
        <div>
            <h1>Order Confirmed succefully!</h1>
            <button type="button" name="backHome" onclick="window.location.href='main.php'">Back to Home</button><br>
        </div>
    </div>
</body>

<footer>
    <div class="navbar">
        <div class="logo">
            <a href="main.php">
                <img src="logo.png" alt="logo" height="100px" width="100px">
            </a>
        </div>
    </div>
</footer>
</html>