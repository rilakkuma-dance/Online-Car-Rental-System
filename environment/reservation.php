<?php
session_start();

if (isset($_GET['clear']) && $_GET['clear'] === 'true') {
    session_unset(); 
    session_destroy();
    header("Location: main.php"); 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carImage = $_POST['carImage'] ?? '';
    $carBrand = $_POST['carBrand'] ?? '';
    $carModel = $_POST['carModel'] ?? '';
    $carYear = $_POST['carYear'] ?? '';
    $carPrice = $_POST['carPrice'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;

    $rentedCar = [
        'carImage' => $carImage,
        'carBrand' => $carBrand,
        'carModel' => $carModel,
        'carYear' => $carYear,
        'carPrice' => $carPrice,
        'quantity' => $quantity
    ];

    $_SESSION['rentedCar'] = $rentedCar;
} elseif (!empty($_SESSION['rentedCar'])) {
    $rentedCar = $_SESSION['rentedCar'];
} else {
    $rentedCar = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Car Rental - Reservation</title>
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
        .items {
            padding: 20px;
        }
        .item-list {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .item-list h2 {
            margin-top: 0;
        }
        .item-list img {
            max-width: 100%;
            border-radius: 10px;
        }
        .item-list form {
            margin-top: 20px;
        }
        .item-list label {
            display: block;
            margin: 10px 0 5px;
        }
        .item-list input[type="text"],
        .item-list input[type="tel"],
        .item-list input[type="email"],
        .item-list input[type="date"],
        .item-list input[type="number"] {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
        .item-list input[type="submit"],
        .item-list button {
            background-color: orange;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 0;
        }
        .item-list input[type="submit"]:hover,
        .item-list button:hover {
            background-color: gray;
        }
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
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
            <div class="shopping-cart" onclick="openCartModal()" style="cursor: pointer;">
                <img src="booking.png" alt="Shopping Cart" height="50px" width="50px">
            </div>
        </div>
    </header>
    <div class="items">
        <div class="item-list">
            <h2>Rent Car</h2>
            <form id="confirmForm" action="confirmation.php" method="post" onsubmit="return validateForm(event)">
            <?php if ($rentedCar): ?>
                <img src="<?= htmlspecialchars($rentedCar['carImage']) ?>" alt="Car Image">
                <label>Car Brand: <?= htmlspecialchars($rentedCar['carBrand']) ?></label>
                <label>Car Model: <?= htmlspecialchars($rentedCar['carModel']) ?></label>
                <label>Price per day: <?= htmlspecialchars($rentedCar['carPrice']) ?></label>
                <label for="quantity">Quantity:
                    <input type="number" id="quantity" name="quantity" value="<?= htmlspecialchars($rentedCar['quantity']) ?>" min="1">
                </label>
                <input type="hidden" name="carImage" value="<?= htmlspecialchars($rentedCar['carImage']) ?>">
                <input type="hidden" name="carBrand" value="<?= htmlspecialchars($rentedCar['carBrand']) ?>">
                <input type="hidden" name="carModel" value="<?= htmlspecialchars($rentedCar['carModel']) ?>">
                <input type="hidden" name="carYear" value="<?= htmlspecialchars($rentedCar['carYear']) ?>">
                <input type="hidden" name="carPrice" value="<?= htmlspecialchars($rentedCar['carPrice']) ?>">
                <input type="hidden" name="quantity" value="<?= htmlspecialchars($rentedCar['quantity']) ?>">

                <label for="startDate">Start Date:</label>
                <input type="date" id="startDate" name="startDate" oninput="calculateCost()" required>
                <div id="startDateError" class="error-message"></div>

                <label for="endDate">End Date:</label>
                <input type="date" id="endDate" name="endDate" oninput="calculateCost()" required>
                <div id="endDateError" class="error-message"></div>

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                <div id="nameError" class="error-message"></div>

                <label for="mobile">Mobile Number:</label>
                <input type="tel" id="mobile" name="mobile" required pattern="[0-9]{10}" oninput="validateMobile()">
                <div id="mobileError" class="error-message"></div>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required oninput="validateEmail()">
                <div id="emailError" class="error-message"></div>

                <label for="driverLicense">Valid Driver's License:</label>
                <input type="checkbox" id="driverLicense" name="driverLicense" required>
                <div id="driverLicenseError" class="error-message"></div>

                <label for="rentalCost">Rental Cost:</label>
                <input type="text" id="rentalCost" name="rentalCost" readonly><br>

                <input type="hidden" name="confirmForm" value="true">
                <input type="submit" name="confirmButton" value="Confirm"><br>
                <button type="button" onclick="cancelReservation()">Cancel</button><br>
            </form>
            <?php else: ?>
                <p>No Selected Car to Rent</p>
                <button type="button" name="backHome" onclick="window.location.href='main.php'">Back to Home</button><br>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function openCartModal() {
            var cartWindow = window.open("reservationpage.php", "_blank", "width=400, height=300");
        }

        window.onbeforeunload = function() {
            var formData = {
                carImage: document.querySelector('input[name="carImage"]').value,
                carBrand: document.querySelector('input[name="carBrand"]').value,
                carModel: document.querySelector('input[name="carModel"]').value,
                carYear: document.querySelector('input[name="carYear"]').value,
                carPrice: document.querySelector('input[name="carPrice"]').value,
                quantity: document.querySelector('input[name="quantity"]').value,
                startDate: document.getElementById('startDate').value,
                endDate: document.getElementById('endDate').value,
                name: document.getElementById('name').value,
                mobile: document.getElementById('mobile').value,
                email: document.getElementById('email').value,
                driverLicense: document.getElementById('driverLicense').checked
            };

            fetch('save_session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });
        };

        function calculateCost() {
            var quantity = parseInt(document.getElementById('quantity').value);
            var pricePerDay = parseFloat('<?= htmlspecialchars($rentedCar['carPrice']) ?>');
            var startDate = new Date(document.getElementById('startDate').value);
            var endDate = new Date(document.getElementById('endDate').value);

            if (!startDate || !endDate || startDate >= endDate) {
                document.getElementById('rentalCost').value = '';
                return;
            }

            var timeDiff = endDate.getTime() - startDate.getTime();
            var days = Math.ceil(timeDiff / (1000 * 3600 * 24));

            if (days === 0) {
                days = 1;
            }

            var rentalCost = quantity * pricePerDay * days;
            document.getElementById('rentalCost').value = rentalCost.toFixed(2);
        }

        function validateForm(event) {
            var isValid = true;

            var startDate = document.getElementById('startDate');
            var endDate = document.getElementById('endDate');
            var name = document.getElementById('name');
            var mobile = document.getElementById('mobile');
            var email = document.getElementById('email');
            var driverLicense = document.getElementById('driverLicense');

            if (startDate.value === '') {
                document.getElementById('startDateError').textContent = 'Start date is required';
                isValid = false;
            } else {
                document.getElementById('startDateError').textContent = '';
            }

            if (endDate.value === '') {
                document.getElementById('endDateError').textContent = 'End date is required';
                isValid = false;
            } else {
                document.getElementById('endDateError').textContent = '';
            }

            if (new Date(startDate.value) >= new Date(endDate.value)) {
                document.getElementById('startDateError').textContent = 'Start date must be before end date';
                document.getElementById('endDateError').textContent = 'End date must be after start date';
                isValid = false;
            }

            if (name.value === '') {
                document.getElementById('nameError').textContent = 'Name is required';
                isValid = false;
            } else {
                document.getElementById('nameError').textContent = '';
            }

            if (!mobile.checkValidity()) {
                document.getElementById('mobileError').textContent = 'Invalid mobile number';
                isValid = false;
            } else {
                document.getElementById('mobileError').textContent = '';
            }

            if (!email.checkValidity()) {
                document.getElementById('emailError').textContent = 'Invalid email address';
                isValid = false;
            } else {
                document.getElementById('emailError').textContent = '';
            }

            if (!driverLicense.checked) {
                document.getElementById('driverLicenseError').textContent = 'You must have a valid driver\'s license';
                isValid = false;
            } else {
                document.getElementById('driverLicenseError').textContent = '';
            }

            if (!isValid) {
                //event.preventDefault();
            }

            return isValid;
        }

        function validateMobile() {
            var mobile = document.getElementById('mobile');
            if (!mobile.checkValidity()) {
                document.getElementById('mobileError').textContent = 'Invalid mobile number';
            } else {
                document.getElementById('mobileError').textContent = '';
            }
        }

        function validateEmail() {
            var email = document.getElementById('email');
            if (!email.checkValidity()) {
                document.getElementById('emailError').textContent = 'Invalid email address';
            } else {
                document.getElementById('emailError').textContent = '';
            }
        }

        function loadFormData() {
            var rentedCar = <?php echo json_encode($rentedCar); ?>;
            if (rentedCar) {
                document.getElementById('carImage').src = rentedCar.carImage;
                document.getElementById('carBrand').innerText = rentedCar.carBrand;
                document.getElementById('carModel').innerText = rentedCar.carModel;
                document.getElementById('carPrice').innerText = rentedCar.carPrice;
                document.getElementById('quantity').value = rentedCar.quantity;
            }
        }

        window.onload = function() {
            loadFormData();
        };

        function cancelReservation() {
    if (confirm("Are you sure you want to cancel your reservation?")) {
        fetch('reservation.php?clear=true')
            .then(response => {
                window.location.href = 'main.php';
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
}

//function checkAvailability(event) {
//   event.preventDefault(); // Prevent form submission

    // Get the selected car model
//    var selectedCarModel = document.querySelector('input[name="carModel"]').value;

    // Perform an asynchronous request to check availability
//    var xhr = new XMLHttpRequest();
///    xhr.open('POST', 'confirmation.php', true);
 //   xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
//    xhr.onreadystatechange = function () {
//        if (xhr.readyState === XMLHttpRequest.DONE) {
//            if (xhr.status === 200) {
//                var response = JSON.parse(xhr.responseText);
//                if (response.available) {
//                    // If available, submit the form
//                    document.getElementById('confirmForm').submit();
//                } else {
//                    // If not available, show a message
//                    alert('Sorry, the selected car model is no longer available. Please choose another.');
//                }
//            } else {
//                // Handle errors
//                console.error('Error:', xhr.statusText);
//            }
//        }
//    };
//    xhr.send('carModel=' + encodeURIComponent(selectedCarModel));
//}

    </script>
</body>
</html>
