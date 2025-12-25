<!--
 2.3 Trip Details Page (trip-details.php)
 -->

<?php
require_once "db_config.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invlid Trip ID");

}

$trip_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("trip not found");
}

//make explode array
$itinerary = explode("|", $trip['itinerary']);
$inclusions = explode("|", $trip['inclusions']);
$exclusions = explode("|", $trip['exclusions']);
$requirements = explode("|", $trip['requirements']);
?>

<!-- ----------------------------- -->

<!DOCTYPE html>

<html>
<head>

    <meta charset="UTF-8">
    <title><?php echo $trip['trip_name']; ?></title>

</head>
<body>

<header>

    <h1>palestine travel company</h1>

    <nav>
        <a href="index.php">Home</a> |
        <a href="tour-packages.php">Tour Packages</a> |
        <a href="search-trips.php">Search Trips</a>
    </nav>

</header>

<h2><?php 

echo $trip['trip_name']; 

?></h2>

<p>
    <strong>Destination:</strong> <?php echo $trip['destination']; ?>
</p>

<p>
    <strong>Duration:</strong> <?php echo $trip['duration_days']; ?> Days
</p>

<p>
    <strong>Price:</strong> $<?php echo $trip['price']; ?>
</p>

<p>
    <strong>Start Date:</strong> <?php echo $trip['start_date']; ?>
</p>

<p>
    <strong>End Date:</strong> <?php echo $trip['end_date']; ?>
</p>

<p>
    <strong>Available Seats:</strong> <?php echo $trip['available_seats']; ?>
</p>

<!-- ================image================== -->
<figure>

    <img src="<?php echo $trip['image_url']; ?>" alt="<?php echo $trip['trip_name']; ?>" width="400">

    <figcaption>
        <?php echo $trip['trip_name']; ?>
    </figcaption>

</figure>

<p><?php echo $trip['description']; ?></p>

<details>
    <summary>Day-by-Day Itinerary</summary>
    <ul>
        <?php foreach ($itinerary as $day): ?>
            <li><?php echo $day; ?></li>
        <?php endforeach; ?>
    </ul>
</details>

<details>
    <summary>Included Services</summary>
    <ul>
        <?php foreach ($inclusions as $item): ?>
            <li>
                <?php echo $item; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</details>

<details>

    <summary>not included</summary>
    <ul>
        <?php foreach ($exclusions as $item): ?>
            <li><?php echo $item; ?></li>
        <?php endforeach; ?>
    </ul>

</details>

<details>

    <summary>Requirements</summary>
    
    <ul>
        <?php foreach ($requirements as $item): ?>
            <li><?php echo $item; ?></li>
        <?php endforeach; ?>
    </ul>

</details>

<br>

<a href="booking.php?id=<?php echo $trip['trip_id']; ?>" target="_blank">
    <button>book this trip</button>
</a>

<footer>
    <p>Palestine Travel Company - Address: Ramallah, Palestine</p>
    <p>Customer Support: info@travel.ps | Tel: 0595878691</p>
    <p>
        <a href="../ass1/about.html">About Us</a> | 
        <a href="../ass1/gallery.html">Gallery</a> | 
        <a href="../ass1/FAQ.html">FAQ</a>
    </p>
</footer>

</body>
</html>








<!-- 

2.3 Trip Details Page (trip-details.php)
Create a new page that displays comprehensive information about a specific trip,
including detailed itinerary and package information retrieved from the database.
The layout and structure must match Assignment 1's detailed package
sections.
Basic Trip Information:
1. Retrieve trip information based on the trip_id passed in the URL using
prepared statements
2. Display trip header information: name, destination, duration, price, dates, and
available seats
3. Show trip image using <figure> and <figcaption> with proper alt attribute
4. Display the main trip description from the database
5. Handle invalid trip IDs gracefully with an appropriate error message
CRITICAL - Detailed Package Information Display:
You MUST use the same HTML structure as Assignment 1. For each of the four
categories below, create a <details> section with a <summary> element containing
the category name. Inside each <details> section, display the items as an <ul>
(unordered list) with <li> elements for each item.
Required Sections (each must use <details> and <ul>

6. Day-by-Day Itinerary
◦ Use <details> with <summary>Day-by-Day Itinerary <summary>
◦ Retrieve the itinerary column from the database
◦ Use PHP explode() to split the string by your delimiter (pipe |)
◦ Display each day as a <li> element inside a <ul>
7. Included Services
◦ Use <details> with <summary>Included Services <summary>
◦ Retrieve the inclusions column from the database
◦ Use explode() to split and display each service as <li> in <ul>
◦ Examples: accommodation, meals, guide, transportation, entrance fees,
insurance
8. Not Included
◦ Use <details> with <summary> Not Included <summary>
◦ Retrieve the exclusions column from the database
◦ Use explode() to split and display each item as <li> in <ul>
◦ Examples: international flights, personal expenses, optional activities, tips
9. Requirements
◦ Use <details> with <summary> Requirements <summary>
◦ Retrieve the requirements column from the database
◦ Use explode() to split and display each requirement as <li> in <ul>
◦ Examples: valid passport, visa, insurance, fitness level
Booking Link:
10.After displaying all detailed package information, include a prominent "Book
This Trip" link/button that opens booking.php?id=[trip_id] in a new
browser tab using target="_blank"

-->
