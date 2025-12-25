<?php

//connect to the database 
$host = "localhost";
$dbname = "travel_company";
$username = "root";       
$password = "";          

try {

    $pdo = new PDO(
        
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password

    );

     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed");
}

?>

<!-- 
2.1 Database Connection
Important Requirements:
• Create a file named db_config.php for database connection
• Use PDO (PHP Data Objects) for all database connections
• Set PDO error mode to PDO::ERRMODE_EXCEPTION
• Use prepared statements for all database queries
• Handle connection errors appropriately
Note: Do NOT use mysqli or mysql functions. Only PDO is accepted for this
assignment.
 -->
