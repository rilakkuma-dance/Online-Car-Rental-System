<?php
session_start(); 

    $user = 'maru1004';
    $pass = 'maru1004';
    $db = 'orders';

    $conn = new mysqli('awseb-e-ugbm6s3pmq-stack-awsebrdsdatabase-atshmxr2rnh3.ci9nb7pi66bb.us-east-1.rds.amazonaws.com', $user, $pass, $db) or die("Unable to connect");

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmForm'])) {

    $user_email = $_POST['email'];
    $rent_start_date = $_POST['startDate'];
    $rent_end_date = $_POST['endDate'];
    $price = $_POST['rentalCost'];
    $carImage = $_POST['carImage'];
    $carBrand = $_POST['carBrand'];
    $carModel = $_POST['carModel'];
    $carYear = $_POST['carYear'];
    $carPrice = $_POST['carPrice'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO orders (user_email, rent_start_date, rent_end_date, price, status) VALUES ('$user_email', '$rent_start_date', '$rent_end_date', '$price', 'Pending')");

    if ($stmt->execute()) {
        $orderId = $conn->insert_id;

        $stmt->close();

        $conn->close();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Load the JSON file
//$jsonData = file_get_contents('cars.json');

// Decode the JSON data
//$cars = json_decode($jsonData, true);

// Initialize availability status
//$available = false;

// Search for the specified car model in the JSON data
//foreach ($cars as $car) {
//   if ($car['model'] === $carModel) {
//        // If the car model is found, check its availability
//        if ($car['availability'] === 'Yes') {
//            $available = true;
//        }
//        break; // Stop searching once the car model is found
//    }
//}

// Prepare JSON response
//$response = array('available' => $available);

// Send JSON response
//header('Content-Type: application/json');
//echo json_encode($response);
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

    button[name="check"] {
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

    button[name="rentButton"]:hover {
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
        <h1>Your Reservation is going to be confirmed soon</h1>
        <div>
        <a href='confirm_order.php?order_id=<?php echo $orderId; ?>'>Click here to confirm your order</a>  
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

<script>
function confirmOrder(event) {
    event.preventDefault();
    const orderId = event.target.getAttribute('data-order-id');
    const carBrand = "<?php echo $carBrand; ?>";
    const carModel = "<?php echo $carModel; ?>";
    const quantity = <?php echo $quantity - 1; ?>;

    fetch('update_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ carBrand: carBrand, carModel: carModel, quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Order confirmed and quantity updated.');
        } else {
            alert('Failed to confirm the order.');
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>