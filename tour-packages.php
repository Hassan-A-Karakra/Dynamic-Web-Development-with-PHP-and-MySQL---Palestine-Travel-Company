<?php
//call teh database conection file
require_once "db_config.php";

//use prepared 
$stmt = $pdo->prepare("SELECT * FROM trips");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- 2.2 Dynamic Tour Packages Page (tour-packages.php) -->
<!DOCTYPE html>
<html>
<head>
    <title>tour packages</title>
</head>
<body>

<header>

    <h1>palestine travel company</h1>
    
    <nav>
        <a href="index.php">Home</a> |
        <a href="search-trips.php">Search Trips</a>
    </nav>

</header>

<h2>available tour packages</h2>

<table border="1">
    <tr>
        <th>Trip Name</th>
        <th>Destination</th>
        <th>Duration (Days)</th>
        <th>Price ($)</th>
        <th>Start Date</th>
        <th>Available Seats</th>
    </tr>

    <?php if (count($trips) > 0): ?>
        <?php foreach ($trips as $t): ?>

            <tr>
                <td>

                    <a href="trip-details.php?id=<?php echo $t['trip_id']; ?>">
                            <?php echo $t['trip_name']; ?>

                    </a>

                </td>

                <td><?php echo htmlspecialchars($t['destination']); ?></td>
                <td><?php echo $t['duration_days']; ?></td>
                <td><?php echo $t['price']; ?></td>
                <td><?php echo $t['start_date']; ?></td>
                <td><?php echo $t['available_seats']; ?></td>

            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>

            <td colspan="6">No trips available.</td>

        </tr>
        
    <?php endif; ?>

</table>


<!-- make footer -->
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
2.2 Dynamic Tour Packages Page (tour-packages.php)

Modify your static tour packages page to dynamically display trips from the
database.
Requirements:
1. Retrieve all trips from the database using a prepared SELECT statement
2. Generate the trips table dynamically with PHP
3. Each trip name in the table should be a clickable link to tripdetails.php?id=[trip_id]
4. Display trip information: name, destination, duration, price, start date, and
available seats
5. No JavaScript or CSS should be used


-->