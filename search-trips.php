<?php

// Part 3: Search and Filter Functionality


require_once "db_config.php";

// initialize result array
$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $destination = $_POST['destination'];
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];
    $min_price   = $_POST['min_price'];
    $max_price   = $_POST['max_price'];
    $min_days    = $_POST['min_days'];

    $sql = "SELECT * FROM trips WHERE 1=1";
    $params = [];

    if (!empty($destination)) {
        $sql .= " AND destination LIKE ?";
        $params[] = "%" . $destination . "%";
    }

    if (!empty($start_date)) {
        $sql .= " AND start_date >= ?";
        $params[] = $start_date;
    }

    if (!empty($end_date)) {
        $sql .= " AND end_date <= ?";
        $params[] = $end_date;
    }

    if (!empty($min_price)) {
        $sql .= " AND price >= ?";
        $params[] = $min_price;
    }

    if (!empty($max_price)) {
        $sql .= " AND price <= ?";
        $params[] = $max_price;
    }

    if (!empty($min_days)) {
        $sql .= " AND duration_days >= ?";
        $params[] = $min_days;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!-- ______________________________________________________ -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Trips</title>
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

<h2>Search for Trips</h2>
<!-- create form -->
<form method="post">

    <label>Destination:</label>
    <input type="text" name="destination" id="destination"><br><br>

    <label>Start Date:</label>
    <input type="date" name="start_date" id="start_date"><br><br>

    <label>End Date:</label>
    <input type="date" name="end_date" id="end_date"><br><br>

    <label>Min Price:</label>
    <input type="number" name="min_price" id="min_price"><br><br>

    <label>Max Price:</label>
    <input type="number" name="max_price" id="max_price"><br><br>

    <label>Min Duration (Days):</label>
    <input type="number" name="min_days" id="min_days"><br><br>

    <button type="submit">Search</button>

</form>

<hr>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

    <?php if (count($results) > 0): ?>

        <h3>Search Results:</h3>

        <table border="1">

            <tr>
                <th>Trip Name</th>
                <th>Destination</th>
                <th>Duration</th>
                <th>Price</th>
                <th>Start Date</th>
            </tr>

            <!-- <br> -->
            <?php foreach ($results as $trip): ?>
                <tr>
                    <td>
                        <a href="trip-details.php?id=<?php echo $trip['trip_id']; ?>" target="_blank">
                            <?php echo $trip['trip_name']; ?>
                        </a>

                    </td>

                    <td><?php echo $trip['destination']; ?></td>
                    <td><?php echo $trip['duration_days']; ?></td>
                    <td><?php echo $trip['price']; ?></td>
                    <td>
                        <?php echo $trip['start_date']; ?>
                    </td>

                </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>
        <p>No trips match your search criteria.</p>
    <?php endif; ?>

<?php endif; ?>

<footer>
    <!--  -->
    <p>Palestine Travel Company - Address : Ramallah, Palestine</p>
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

Part 3: Search and Filter Functionality
3.1 Search Form
Create a search page (search-trips.php) that allows customers to filter trips based
on multiple criteria.
Search Form Requirements:
• Destination: Dropdown or text input for destination search
• Date Range: Start date and end date inputs
• Price Range: Minimum and maximum price inputs
• Duration: Minimum number of days (optional filter)
• Submit button to perform the search
3.2 Search Results Display
Requirements:
1. Process the search form submission using PHP
2. Build a dynamic SQL query based on selected filters using prepared
statements
3. Display results in an HTML table with columns: Trip Name, Destination,
Duration, Price, Start Date
4. Make the trip name in the results table clickable
5. When clicked, the trip name should open trip-details.php in a new browser
tab using target="_blank"
6. Display a message if no trips match the search criteria
7. All filters should work independently and in combination
Example: A user should be able to search for trips to Jerusalem that cost between
$500-$1000 and start between January 1 and March 31.


-->