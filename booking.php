<?php

// Part 4: Trip Booking System

require_once "db_config.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Trip ID");
}

$trip_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("trip not found");
}
?>

<!-- ***************************************** -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Trip</title>
</head>
<body>

<header>

    <h1>palestine travel Company</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="tour-packages.php">Tour Packages</a> |
        <a href="search-trips.php">Search Trips</a>
    </nav>

</header>

<h2>Booking for: <?php echo $trip['trip_name']; ?></h2>

<p>
    <strong>Destination:</strong> <?php echo $trip['destination']; ?>
</p>

<p>
    <strong>Dates:</strong> <?php echo $trip['start_date']; ?> to <?php echo $trip['end_date']; ?></p>
<p>
    <strong>Duration:</strong> <?php echo $trip['duration_days']; ?> Days
</p>

<p>
    <strong>Price per Person:</strong> $<?php echo $trip['price']; ?>
</p>

<p>
    <strong>Available Seats:</strong> <?php echo $trip['available_seats']; ?>
</p>

<hr>

<h3>Booking Form</h3>

<form method="post" action="process-booking.php">

    <input type="hidden" name="trip_id" value="<?php echo $trip['trip_id']; ?>">
    <input type="hidden" name="trip_name" value="<?php echo $trip['trip_name']; ?>">
    <input type="hidden" name="trip_price" value="<?php echo $trip['price']; ?>">

    <label>Full Name:</label><br>
    <input type="text" name="customer_name" id="name" required><br><br>

    <label>Email Address:</label><br>
    <input type="email" name="customer_email" id="email" required><br><br>

    <label>Phone Number:</label><br>
    <input type="tel" name="customer_phone" id="phone" required><br><br>

    <label>Number of Travelers:</label><br>
    <input type="number" name="num_travelers" id="travelers" min="1" required><br><br>

    <label>Special Requests:</label><br>
    <textarea name="special_requests" id="requests"></textarea><br><br>

    <label>Payment Method:</label><br>
    <input type="radio" name="payment_method" value="Visa Card" id="visa" required> 
    <label for="visa">Visa Card</label>
    <input type="radio" name="payment_method" value="Master Card" id="master"> 
    <label for="master">Master Card</label>
    <br><br>

    <label>Card Number (16 digits):</label><br>
    <input type="text" name="card_number" id="card_number" required><br><br>

    <label>Cardholder Name:</label><br>
    <input type="text" name="card_name" id="card_name" required><br><br>

    <label>Expiry Date (MM/YYYY):</label><br>
    <input type="text" name="expiry_date" id="expiry" placeholder="MM/YYYY" required><br><br>

    <button type="submit">Confirm Booking</button>

</form>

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

Part 4: Trip Booking System
4.1 Booking Page (booking.php)
Create a separate booking page that receives the trip ID from the URL and displays
a booking form with pre-filled trip information.
Page Requirements:
• Retrieve trip details based on the trip_id parameter from the URL
• Display trip information at the top of the page:
◦ Trip name and destination
◦ Trip dates and duration
◦ Price per person
◦ Available seats
• Use hidden input fields to store trip_id, trip_name, and trip_price in the
booking form
• Handle invalid or missing trip IDs with an appropriate error message
4.2 Booking Form
The booking form should include all necessary fields for completing a trip
reservation.
Booking Form Fields:
Customer Information:
• Full Name (required, text input)
• Email Address (required, email input)
• Phone Number (required, tel input)
Booking Details:
• Number of Travelers (required, number input, minimum 1)
• Special Requests (optional, textarea)
Payment Information:
    • Payment Method (required, radio buttons: Visa Card, Master Card)
• Card Number (required if card payment, text input, only digits are accepted,
16 digits only)
• Cardholder Name (required if card payment, text input, accept alphaptical
character )
• Expiry Date (required if card payment,text input, only accept input in the
following format MM/YYYY, and use palce holder to show the accepted format
to the user)
• Submit button to process the booking
• Add labels for all input elements and use the for attribute to ensure that the
labels are linked to their corresponding input fields.



-->