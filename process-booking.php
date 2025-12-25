<?php

// 4.3 Booking Processing (process-booking.php)

require_once "db_config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request");
}

$trip_id = $_POST['trip_id'];
$trip_name = $_POST['trip_name'];
$trip_price = $_POST['trip_price'];

$customer_name  = trim($_POST['customer_name']);
$customer_email = trim($_POST['customer_email']);
$customer_phone = trim($_POST['customer_phone']);
$num_travelers  = (int) $_POST['num_travelers'];
$special_requests = trim($_POST['special_requests']);

$payment_method = $_POST['payment_method'];
$card_number = $_POST['card_number'];
$card_name = $_POST['card_name'];
$expiry_date = $_POST['expiry_date'];

if (
    empty($customer_name) || empty($customer_email) || empty($customer_phone) ||
    empty($num_travelers) || empty($payment_method) || empty($card_number) ||
    empty($card_name) || empty($expiry_date)
) {

    // echo "All required fields must be filled";
    die("All required fields must be filled");
}

if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
    // echo "invalid email format";
}

if ($num_travelers < 1) {
    die("Number of travelers must be at least 1");
    // echo "number of travelers must be at least 1";
}

if (!preg_match('/^[0-9]{16}$/', $card_number)) {
    die("Card number must be exactly 16 digits");
}

if (!preg_match('/^[a-zA-Z\s]+$/', $card_name)) {
    die("Cardholder name must contain only alphabetical characters");
}

if (!preg_match('/^(0[1-9]|1[0-2])\/\d{4}$/', $expiry_date)) {
    // echo "expiry date must be in MM/YYYY format";
    die("Expiry date must be in MM/YYYY format");
}


// Check available seat
$stmt = $pdo->prepare("SELECT available_seats, destination FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    die("Trip not found");
}

if ($num_travelers > $trip['available_seats']) {
    die("Not enough available seats");
}

$trip_destination = $trip['destination'];

$total_amount = $trip_price * $num_travelers;

$last_four = substr($card_number, -4);

try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings 
        (trip_id, customer_name, customer_email, customer_phone, num_travelers, total_amount, payment_method, card_number, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $trip_id,
        $customer_name,
        $customer_email,
        $customer_phone,
        $num_travelers,
        $total_amount,
        $payment_method,
        $last_four,
        $special_requests
    ]);

    $booking_id = $pdo->lastInsertId();

    $stmt_update_seats = $pdo->prepare("
        UPDATE trips 
        SET available_seats = available_seats - ? 
        WHERE trip_id = ?
    ");
    $stmt_update_seats->execute([$num_travelers, $trip_id]);

} catch (PDOException $e) {
    // echo "error" . $e->getMessage();
    die("Database error: " . $e->getMessage());
}
?>
<!-- ////////////////////////////////////// -->


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking confirmation</title>
</head>
<body>

<header>
    <h1>Palestine Travel Company</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="tour-packages.php">Tour Packages</a> |
        <a href="search-trips.php">Search Trips</a>
    </nav>
</header>

<h2>Booking Confirmed Successfully</h2>

<p>
    <strong>Booking ID:</strong> <?php echo $booking_id; ?>
</p>

<p>
    <strong>Customer Name:</strong> <?php echo htmlspecialchars($customer_name); ?>
</p>

<p>
    <strong>Trip:</strong> <?php echo htmlspecialchars($trip_name); ?>
</p>

<p>
    <strong>Destination:</strong> <?php echo htmlspecialchars($trip_destination); ?>
</p>

<p>
    <strong>Number of Travelers:</strong> <?php echo $num_travelers; ?>
</p>

<p>
    <strong>Total Amount Paid:</strong> $<?php echo $total_amount; ?>
</p>

<br>
<a href="tour-packages.php">Back to Tour Packages</a>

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

4.3 Booking Processing (process-booking.php)
Create a PHP file to process the booking form submission and store the booking in
the database.
Requirements:
1. Receive form data including the hidden fields (trip_id, trip_name, trip_price)
2. Validate all form inputs on the server side
◦ Check that all required fields are filled
◦ Validate email format
◦ Ensure number of travelers is positive and does not exceed available
seats
3. Check available seats before processing the booking
◦ Prevent overbooking by verifying current availability from the database
4. Calculate the total amount (trip_price × number of travelers)
5. Use a prepared statement to insert the booking into the bookings table
6. Update the available seats in the trips table
◦ Reduce available_seats by the number of travelers booked
7. Display a confirmation message with booking details
◦ Booking ID
◦ Customer name
◦ Trip name and destination
◦ Number of travelers
◦ Total amount paid
8. Handle errors appropriately (e.g., database errors, validation failures)


-->