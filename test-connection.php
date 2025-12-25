<?php

require_once "db_config.php";
echo "database connect successfully";
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>PHP MySQL Connection Example</title>

</head>

<body>

    <?php

    
        //hostname or servername where the database is located
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "std";

        $conn= new Pdo("mysql:host=$servername;dbname=$dbname", $username, $password);
     
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        if ($conn->getAttribute(PDO::ATTR_EMULATE_PREPARES) === false) {
            echo "Emulated prepared statements are turned OFF.<br>";
        } else {
            echo "Emulated prepared statements are turned ON.<br>";
        }
        
    ?>

    <form action="" method="post">
        <center>

            <input type="submit" name="submit" value="Connect to Database">

        </center>

    </form>

</body>
</html>


<?php
// Database credentials
$host = 'localhost'; // or your host
$dbname = 'your_database';
$username = 'your_username';
$password = 'your_password';

try {
    // Create a PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // SQL query to fetch all users
    $sql = "SELECT id, name, email FROM users";
    
    // Prepare and execute the query
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // Fetch all users
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Check if users exist
    if ($users) {
        echo "<h2>Users List:</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
        
        // Loop through and display each user
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "No users found.";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Close the database connection
$pdo = null;
?>



<!-- <?php

// $host = "localhost";
// $dbname = "travel_company";
// $username = "root";
// $password = "";

// try {
//     $pdo = new PDO(
//         "mysql:host=$host;dbname=$dbname;charset=utf8",
//         $username,
//         $password
//     );
// //     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     echo "Database connection successful<br>";
// } catch (PDOException $e) {
//     echo "Database connection failed: " . $e->getMessage();
//     exit;
// }

// function validateInput($input) {
//     return trim(htmlspecialchars($input));
// }

// function addNewTrip($name, $destination, $duration, $price, $start_date, $end_date, $available_seats) {
//     global $pdo;
//     $stmt = $pdo->prepare("INSERT INTO trips (trip_name, destination, duration_days, price, start_date, end_date, available_seats) VALUES (:trip_name, :destination, :duration_days, :price, :start_date, :end_date, :available_seats)");
//     $stmt->bindParam(':trip_name', $name);
//     $stmt->bindParam(':destination', $destination);
//     $stmt->bindParam(':duration_days', $duration);
//     $stmt->bindParam(':price', $price);
//     $stmt->bindParam(':start_date', $start_date);
//     $stmt->bindParam(':end_date', $end_date);
//     $stmt->bindParam(':available_seats', $available_seats);
//     try {
//         $stmt->execute();
//         echo "New trip added successfully.<br>";
//     } catch (PDOException $e) {
//         echo "Error adding trip: " . $e->getMessage() . "<br>";
//     }
// }

// function getAllTrips() {
//     global $pdo;
//     $stmt = $pdo->prepare("SELECT * FROM trips");
//     $stmt->execute();
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }

// $trips = getAllTrips();
// foreach ($trips as $trip) {
//     echo "Trip Name: " . $trip['trip_name'] . "<br>";
//     echo "Destination: " . $trip['destination'] . "<br>";
//     echo "Duration: " . $trip['duration_days'] . " days<br>";
//     echo "Price: $" . $trip['price'] . "<br>";
//     echo "Start Date: " . $trip['start_date'] . "<br>";
//     echo "End Date: " . $trip['end_date'] . "<br>";
//     echo "Available Seats: " . $trip['available_seats'] . "<br><br>";
// }

// function bookTrip($trip_id, $customer_name, $customer_email, $num_travelers) {
//     global $pdo;
//     $stmt = $pdo->prepare("SELECT available_seats FROM trips WHERE trip_id = :trip_id");
//     $stmt->bindParam(':trip_id', $trip_id);
//     $stmt->execute();
//     $trip = $stmt->fetch(PDO::FETCH_ASSOC);
    // if ($trip['available_seats'] >= $num_travelers) {
    //     $stmt = $pdo->prepare("INSERT INTO bookings (trip_id, customer_name, customer_email, num_travelers) VALUES (:trip_id, :customer_name, :customer_email, :num_travelers)");
    //     $stmt->bindParam(':trip_id', $trip_id);
    //     $stmt->bindParam(':customer_name', $customer_name);
    //     $stmt->bindParam(':customer_email', $customer_email);
        // $stmt->bindParam(':num_travelers', $num_travelers);
        // try {
            // $stmt->execute();
            // $new_seats = $trip['available_seats'] - $num_travelers;
            // $updateStmt = $pdo->prepare("UPDATE trips SET available_seats = :new_seats WHERE trip_id = :trip_id");
            // $updateStmt->bindParam(':new_seats', $new_seats);
            // $updateStmt->bindParam(':trip_id', $trip_id);
            // $updateStmt->execute();
            // echo "Booking successful!<br>";
        // } catch (PDOException $e) {
            // /echo "Error during booking: " . $e->getMessage() . "<br>";
        // }
    // } else {
        // echo "Not enough available seats for booking.<br>";
    // /}
// }

// addNewTrip("Gaza Beach Weekend", "Gaza", 3, 500, "2025-07-01", "2025-07-03", 30);
// bookTrip(1, "John Doe", "john.doe@example.com", 2);

// $pdo = null;

?> -->

<p></p>>
1
Computer Science Department
Web Application and Technologies (COMP 334)
First Semester 2025/2026
Assignment 2: Dynamic Web Development with PHP and MySQL
Due Date 10/12/2025
Palestine Travel Company - Dynamic Website
Assignment Overview
In this assignment, you will transform your static HTML website from Assignment 1
into a fully functional, data-driven web application. You will integrate a MySQL
database using PHP and PDO (PHP Data Objects) to dynamically generate content,
implement search functionality, and create a booking system.
Important: This assignment builds directly on Assignment 1. You will modify and
enhance your existing static pages to work with a database backend.
Learning Objectives
By completing this assignment, students will:
• Design and implement a relational database schema for a travel company
• Use PHP to connect to MySQL databases using PDO and prepared
statements
• Dynamically generate HTML pages from database records
• Implement search and filter functionality with multiple criteria
• Handle form submissions securely using prepared statements
• Create a booking system with customer and payment data validation
Assignment Requirements
Part 1: Database Design and Implementation
1.1 Database Schema
Create a MySQL database named travel_company with the following tables:
A) Trips Table
Column Name Data Type Description
trip_id INT PRIMARY KEY
AUTO_INCREMENT
Unique identifier for each trip
trip_name VARCHAR(200) Name of the tour package
destination VARCHAR(200) Main destination or cities covered
duration_days INT Number of days for the trip
2
Column Name Data Type Description
price DECIMAL(10,2) Price per person in USD
start_date DATE Trip start date
end_date DATE Trip end date
available_seats INT Number of available seats
description TEXT Brief trip description
itinerary TEXT Day-by-day itinerary (use newlines or
delimiters)
inclusions TEXT Services included (use newlines or
delimiters)
exclusions TEXT What's not included (use newlines or
delimiters)
requirements TEXT Travel requirements (use newlines or
delimiters)
image_url VARCHAR(255) Path to trip image
B) Bookings Table
Column Name Data Type Description
booking_id INT PRIMARY KEY
AUTO_INCREMENT
Unique identifier for each booking
trip_id INT FOREIGN KEY References trips(trip_id)
customer_name VARCHAR(100) Full name of the customer
customer_email VARCHAR(100) Customer email address
customer_phone VARCHAR(20) Customer phone number
num_travelers INT Number of travelers in booking
total_amount DECIMAL(10,2) Total booking amount
payment_method VARCHAR(50) Payment method used
card_number VARCHAR(20) Last 4 digits of card (for display only)
booking_date TIMESTAMP DEFAULT
CURRENT_TIMESTAMP
Date and time of booking
special_requests TEXT Customer special requests or notes
1.2 Database Population
3
Populate the trips table with at least 10 different tour packages covering various
Palestinian destinations. Include a variety of:
• Different destinations (Jerusalem, Bethlehem, Ramallah, Jericho, Hebron,
Nablus, etc.)
• Various price ranges ($300 to $2000)
• Different trip durations (2 days to 14 days)
• Multiple date ranges throughout the year
Storing Detailed Package Information:
For each trip, you must populate the four additional TEXT columns (itinerary,
inclusions, exclusions, requirements) with detailed information. Use delimiter
(pipe |) to separate list items that will be displayed as separate bullet points.
Example for a 7-day trip:
itinerary column:
"Day 1: Arrival in Jerusalem and Old City tour|Day 2: Visit Al-Aqsa Mosque and
Dome of the Rock|Day 3: Bethlehem and Church of the Nativity|Day 4: Hebron
and Abraham's Tomb|Day 5: Jericho and the Dead Sea|Day 6: Nablus and
historical sites|Day 7: Departure"
inclusions column:
"6 nights in 4-star hotels|Daily breakfast and dinner|Professional Englishspeaking guide|Air-conditioned transportation|All entrance fees to sites|Travel
insurance"
exclusions column:
"International flights|Lunch meals|Personal expenses|Optional activities|Tips for
guide and driver"
requirements column:
"Valid passport (6 months validity)|Travel visa if required|Travel
insurance|Moderate fitness level|Comfortable walking shoes"
Note: In your PHP code, you will use the explode() function to split these strings
and display each item as a list element.
Part 2: Converting Static Pages to Dynamic PHP Pages
2.1 Database Connection
Important Requirements:
• Create a file named db_config.php for database connection
• Use PDO (PHP Data Objects) for all database connections
• Set PDO error mode to PDO::ERRMODE_EXCEPTION
• Use prepared statements for all database queries
• Handle connection errors appropriately
Note: Do NOT use mysqli or mysql functions. Only PDO is accepted for this
assignment.
2.2 Dynamic Tour Packages Page (tour-packages.php)
4
Modify your static tour packages page to dynamically display trips from the
database.
Requirements:
1. Retrieve all trips from the database using a prepared SELECT statement
2. Generate the trips table dynamically with PHP
3. Each trip name in the table should be a clickable link to tripdetails.php?id=[trip_id]
4. Display trip information: name, destination, duration, price, start date, and
available seats
5. No JavaScript or CSS should be used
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
5
9. Requirements
◦ Use <details> with <summary> Requirements <summary>
◦ Retrieve the requirements column from the database
◦ Use explode() to split and display each requirement as <li> in <ul>
◦ Examples: valid passport, visa, insurance, fitness level
Booking Link:
10.After displaying all detailed package information, include a prominent "Book
This Trip" link/button that opens booking.php?id=[trip_id] in a new
browser tab using target="_blank"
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
6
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
7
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
Technical Requirements
1. PHP and Database Requirements
• PDO Only: Use PHP Data Objects (PDO) for all database operations. Do
NOT use mysqli or mysql functions.
• Prepared Statements: ALL database queries must use prepared statements
with parameter binding to prevent SQL injection.
• Error Handling: Set PDO error mode to PDO::ERRMODE_EXCEPTION and
implement proper error handling with try-catch blocks.
• No JavaScript: All functionality must be implemented using PHP only. No
JavaScript code should be present.
• No CSS: Focus on functionality only. No CSS styling should be applied.
2. Code Organization
• Create a separate db_config.php file for database configuration
• Use meaningful variable and function names
• Add comments to explain complex logic
• Keep code properly indented and formatted
8
3. File Structure
Your assignment folder should contain:
Ass2/
├── db_config.php
├── index.php
├── tour-packages.php
├── trip-details.php
├── search-trips.php
├── booking.php
├── process-booking.php
├── database.sql (database creation script)
└── images/
└── (trip images)
Update the assignment folder at the CS host by creating the Ass2 folder, and update
the index page of the assignment folder to refer to the Ass2 index page.
4. Security Best Practices
• SQL Injection Prevention: Always use prepared statements with bound
parameters
• Input Validation: Validate all user inputs on the server side
• Output Escaping: Use htmlspecialchars() when displaying user-provided
data
• Error Messages: Do not display detailed database error messages to users
5. General Requirements for all pages.
• All pages should include a header with the store name, logo, and navigation for
all site pages.
• All pages should include a footer with the following information: store address,
customer support information: telephone number, email address, and a link to
the About Us , Gallery, FAQ page, which discrped in Assignemnt 1. The footer
information should always appear at the bottom of each page.
• In your web pages, you should use semantic tags like <article>, <nav>, or
<footer> (for example), and some parts make sense to wrap inside a tag such
as <section> or <figure> instead of generic HTML tags like <div>.
• You must use relative addresses for all links to the documents and resources
within your site.
9
Submission Requirements
1. Live Website
• Your website must be live and accessible at:
http://web{STUDENT_ID}.studentsprojects.ritaj.ps/Ass2/
• Database must be created on the CS host MySQL server
• All pages must be functional and accessible through navigation
• Verify that all database operations work correctly
2. ITC Submission
Create a ZIP file named assTwo-stID.zip (where stID is your student ID) containing:
6. All PHP files
7. Database creation script (database.sql)
8. Images folder with all trip images
9. A README.txt file with: database name, table names, any special instructions
for testing
3. Important Notes
• Deadline: 10/12/2025
• Work must be uploaded to BOTH CShost AND ITC for grading
• Submissions with only CShost OR only ITC will not be graded
Academic Integrity
This is an individual assignment. While you may discuss general concepts with
classmates, all code must be your own work. Copying code from online sources or
other students will result in academic penalties according to university policy.
You may consult: PHP documentation, class materials, textbooks, and W3Schools
for syntax reference. You may NOT copy complete code solutions from any source.
Tips and Best Practices
1. Start Early: Database-driven applications require time for design,
implementation, and testing.
2. Test Incrementally: Test each feature as you complete it, don't wait until the
end.
3. Back Up Regularly: Save backups of your database and code frequently.
4. Test Edge Cases: Test with invalid inputs, empty forms, non-existent IDs,
etc.
5. Use Descriptive Error Messages: Help users understand what went wrong.
6. Comment Your Code: Explain complex queries and business logic.
7. Ask Questions: Don't hesitate to ask for clarification during office hours.
Good luck with your assignment!
Remember: Building database-driven applications is a valuable skill.
Take your time, test thoroughly, and enjoy the learning process!


</p>
