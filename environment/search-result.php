<!DOCTYPE html>
<html>
<head>
    <title>Online Car Rental</title>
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

    .menu-bar {
    background-color: #333;
    overflow: auto;
    border-radius: 5px;
    }

    .menu-bar ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    }

    .menu-bar li {
    float: left;
    }

    .menu-bar li a {
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
    }

    .menu-bar li a:hover {
    background-color: #555;
    }

    .menu-bar .active {
    background-color: orange;
    }

    .menu-bar .sub-menu-1,
    .menu-bar .sub-menu-2 {
    display: none;
    position: absolute;
    background-color: orange;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
    z-index: 1;
    }

    .menu-bar .sub-menu-1 a,
    .menu-bar .sub-menu-2 a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    text-align: left;
    }

    .menu-bar .sub-menu-2 li {
    display: inline-block;
    }

    .menu-bar .sub-menu-1 a:hover,
    .menu-bar .sub-menu-2 a:hover {
    background-color: #ddd;
    }

    .menu-bar li:hover > .sub-menu-1,
    .menu-bar .sub-menu-1 li:hover > .sub-menu-2 {
    display: block;
    }

    .search-bar {
        position: relative;
        display: flex;
        align-items: center;
        border-radius: 5px;
        padding: 5px;
    }

    .search-bar input[type="text"] {
        padding: 8px;
        margin-right: 10px;
        border: 1px solid #ccc;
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

    #suggestions {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        z-index: 999;
        width: calc(100% - 10px);
        max-height: 150px;
        overflow-y: auto;
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .suggestion {
        padding: 8px;
        cursor: pointer;
    }

    .suggestion:hover {
        background-color: #f5f5f5;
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

    button[name="rentButton"] {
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
        
        <div class="menu-bar">
  <ul>
    <li class="active"><a href="#"><i class="fa fa-home" id="hideButton"></i>Browse Cars</a>
      <ul class="sub-menu-1">
        <li><a href="#">Type</a>
          <ul class="sub-menu-2">
            <li><a href="sedan.php">Sedan</a></li>
            <li><a href="suv.php">SUV</a></li>
            <li><a href="convertible.php">Convertible</a></li>
            <li><a href="hatchback.php">Hatchback</a></li>
          </ul>
        </li>
        <li><a href="#">Brand</a>
          <ul class="sub-menu-2">
            <li><a href="ford.php">Ford</a></li>
            <li><a href="mazda.php">Mazda</a></li>
            <li><a href="bmw.php">BMW</a></li>
            <li><a href="subaru.php">Subaru</a></li>
            <li><a href="lexus.php">Lexus</a></li>
            <li><a href="chavrolet.php">Chaevrolet</a></li>
            <li><a href="hyundai.php">Hyundai</a></li>
            <li><a href="jaguar.php">Jaguar</a></li>
          </ul>
        </li>
      </ul>
    </li>
  </ul>
</div>

        <form action="search-result.php" method="GET" class="search-bar">
            <input type="text" name="search" id="searchInput" placeholder="Sedan, Ford...">
            <div id="suggestions"></div>
            <input type="submit" value="Search" id="searchButton">
        </form>

        <div class="shopping-cart" onclick="openCartModal()" style="cursor: pointer;">
            <img src="booking.png" alt="Shopping Cart" height="50px" width="50px">
        </div>
    </div>
</header>

    <div id="car-container"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#searchInput').keyup(function() {
        var query = $(this).val().toLowerCase();
        $.ajax({
            url: 'cars.json',
            type: 'GET',
            dataType: 'json',
            success: function(carsData) {
                var matches = carsData.filter(function(car) {
                    var carString = car.type.toLowerCase() + ' ' + car.brand.toLowerCase() + ' ' + car.model.toLowerCase() + ' ' + car.description.toLowerCase();
                    var words = query.split(' ');
                    return words.every(function(word) {
                        return carString.includes(word);
                    });
                });
                $('#suggestions').empty();
                matches.slice(0, 10).forEach(function(suggestion) {
                    $('#suggestions').append('<div class="suggestion">' + suggestion.brand + ' ' + suggestion.model + '</div>');
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching cars data:', error);
            }
        });
    });

    $(document).on('click', '.suggestion', function() {
        var suggestion = $(this).text();
        $('#searchInput').val(suggestion);
        $('#suggestions').empty(); 
    });
});

    window.onclick = function(event) {
        var modal = document.getElementById("cartModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    function openCartModal() {
    var cartWindow = window.open("reservationpage.php", "_blank", "width=400, height=300");
    }

document.addEventListener('DOMContentLoaded', () => {
    const searchParams = new URLSearchParams(window.location.search);
    const searchQuery = searchParams.get('search');
    const carContainer = document.getElementById('car-container');

    if (searchQuery) {
        fetch('cars.json')
            .then(response => response.json())
            .then(data => {
                const filteredCars = data.cars.filter(car =>
                    car.brand.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    car.model.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    car.type.toLowerCase().includes(searchQuery.toLowerCase())
                );

                if (filteredCars.length > 0) {
                    displaySearchResults(filteredCars);
                } else {
                    displayNoResults();
                }
            })
            .catch(error => console.error('Error fetching car data:', error));
    }

    function displaySearchResults(cars) {
        carContainer.innerHTML = ''; 
        cars.forEach(car => {
            const carCard = document.createElement('div');
            carCard.classList.add('car-card');

            const carImage = document.createElement('img');
            carImage.src = car.image;

            const carDetails = document.createElement('div');
            carDetails.classList.add('car-details');
            carDetails.innerHTML = `
                <form id="rentForm_${car.model}" method="POST" action="reservation.php">
                    <h3>${car.brand} ${car.model} (${car.year})</h3>
                    <input type="hidden" name="carImage" value="${car.image}">
                    <input type="hidden" name="carBrand" value="${car.brand}">
                    <input type="hidden" name="carModel" value="${car.model}">
                    <input type="hidden" name="carYear" value="${car.year}">
                    <input type="hidden" name="carPrice" value="${car.price_per_day}">
                    <input type="hidden" name="carAvailability" value="${car.availability}">
                    <p>Type: ${car.type}</p>
                    <p>Mileage: ${car.mileage} miles</p>
                    <p>Fuel Type: ${car.fuel_type}</p>
                    <p>Seats: ${car.seats}</p>
                    <p>Price/Day: $${car.price_per_day}</p>
                    <p>Description: ${car.description}</p>
                    <button name="rentButton" ${car.quantity > 0 ? '' : 'disabled'} style="${car.quantity > 0 ? '' : 'background-color: gray; cursor: not-allowed;'}">
                        ${car.quantity > 0 ? 'Rent' : 'Unavailable'}
                    </button>
                </form>
            `;

            carCard.appendChild(carImage);
            carCard.appendChild(carDetails);
            carContainer.appendChild(carCard);
        });
    }

    function displayNoResults() {
        carContainer.innerHTML = '<p>No results found.</p>';
    }
});


function submitRentForm(carModel) {
  const form = document.getElementById('rentForm_' + carModel);
  form.submit();
}

const searchInput = document.getElementById('searchInput');
const suggestionsContainer = document.getElementById('suggestions');

const allSuggestions = ['Sedan', 'Ford', 'Toyota', 'Honda', 'BMW', 'Subaru', 'SUV', 'Convertible', 'Hatchback', 'Mazda', 'Lexus', 'Chaevrolet', 'Hyundai', 'Jaguar'];
const recentKeywords = ['Compact', 'Mercedes', 'Electric'];

async function getSuggestions(keyword) {
    const filteredSuggestions = allSuggestions.filter(suggestion =>
        suggestion.toLowerCase().includes(keyword.toLowerCase())
    );

    suggestionsContainer.innerHTML = '';
    if (filteredSuggestions.length > 0) {
        filteredSuggestions.forEach(suggestion => {
            const div = document.createElement('div');
            div.textContent = suggestion;
            suggestionsContainer.appendChild(div);
        });
    } else {
        displayGridView(keyword);
    }
}

function displayGridView(keyword) {
    const bestMatches = ['Ford Mustang', 'Toyota Camry', 'Honda Civic'];
    
    suggestionsContainer.innerHTML = '';
    bestMatches.forEach(match => {
        const div = document.createElement('div');
        div.textContent = match;
        suggestionsContainer.appendChild(div);
    });
}

searchInput.addEventListener('input', function() {
    const keyword = this.value.trim();
    if (keyword === '') {
        suggestionsContainer.innerHTML = '';
        return;
    }
    getSuggestions(keyword);
});

searchInput.addEventListener('focus', async function() {
    if (this.value.trim() === '') {
        suggestionsContainer.innerHTML = '';
        recentKeywords.forEach(keyword => {
            const div = document.createElement('div');
            div.textContent = keyword;
            suggestionsContainer.appendChild(div);
        });
    }
});

searchInput.addEventListener('blur', function() {
    suggestionsContainer.innerHTML = '';
});
</script>