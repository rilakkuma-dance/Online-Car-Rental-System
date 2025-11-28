<?php
session_start(); 

if (isset($_SESSION['rentedCars'])) {
    $rentedCars = $_SESSION['rentedCars'];
} else {
    $rentedCars = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carImage = $_POST['carImage'] ?? '';
    $carBrand = $_POST['carBrand'] ?? '';
    $carModel = $_POST['carModel'] ?? '';
    $carYear = $_POST['carYear'] ?? '';

    $rentedCars[] = [
        'carImage' => $carImage,
        'carBrand' => $carBrand,
        'carModel' => $carModel,
        'carYear' => $carYear
    ];

    $_SESSION['rentedCars'] = $rentedCars;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Online Car Rental - Reservation</title>
    <style>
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

    button[name="reservationButton"] {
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

    button[name="reservationButton"]:hover {
        background-color: gray;
    }

    button[name="confirmButton"] {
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

    button[name="confirmButton"]:hover {
        background-color: gray;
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

    .close:hover,
    .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
    }

</style>
</head>
<body>
    <header>
    <div class="navbar">
        <div class="logo">
            <a href="main.php">
                <img src="logo.png" alt="logo" height="100px" width="100px">
            </a>
        </div>    
    </header>
    <div class="items">
        <div class="item-list">
            <ul>
                <h2>Rent Car</h2>
                <?php if (!empty($rentedCar['carImage'])): ?>
                    <img src="<?= htmlspecialchars($rentedCar['carImage']) ?>" alt="Car Image" width="200" height="100"><br>
                <?php else: ?>
                    <p>No image available</p>
                <?php endif; ?>
                <label><p>Car Brand: <?= htmlspecialchars($rentedCar['carBrand']) ?></p></label>
                <label><p>Car Model: <?= htmlspecialchars($rentedCar['carModel']) ?></p></label>
                <label><p>Price per day: <?= htmlspecialchars($rentedCar['carPrice']) ?></p></label>
                <label><p>Quantity: <?= htmlspecialchars($rentedCar['quantity']) ?></p></label>
                <form action="confirmation.php" method="POST">
                    <input type="hidden" name="carImage" value="<?= htmlspecialchars($rentedCar['carImage']) ?>">
                    <input type="hidden" name="carBrand" value="<?= htmlspecialchars($rentedCar['carBrand']) ?>">
                    <input type="hidden" name="carModel" value="<?= htmlspecialchars($rentedCar['carModel']) ?>">
                    <input type="hidden" name="carYear" value="<?= htmlspecialchars($rentedCar['carYear']) ?>">
                    <input type="hidden" name="carPrice" value="<?= htmlspecialchars($rentedCar['carPrice']) ?>">
                    <input type="hidden" name="quantity" value="<?= htmlspecialchars($rentedCar['quantity']) ?>">
                    <form action="main.php" method="POST" id="backHomeForm">
                    <button type="button" name="backHome">Back to Home</button>
                    </form>
                </form>
            </ul>
        </div>
    </div>
    <footer>
    <div class="navbar">
        <div class="logo">
            <a href="main.php">
                <img src="logo.png" alt="logo" height="100px" width="100px">
            </a>
        </div>
    </div>
</footer>
</body>
</html>

<script>
    function confirmButton() {
        window.location.href = "confirmation.php";
    }

    document.querySelector('[name="backHome"]').addEventListener('click', function() {
        window.location.href = "main.php";
    });

    document.querySelector('[name="reservationButton"]').addEventListener('click', function() {
        window.location.href = "reservationpage.php";
    });
</script>