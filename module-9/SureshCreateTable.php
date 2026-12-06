<?php
/*
Suresh Shrestha
Module 8.2 Assignment
11/24/2026
Description: This program connects to the baseball_01 database
using MySQLi and creates a books table. 
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Books Table</title>
</head>
<body>
<h1>Create Books Table</h1>

<?php
// Create database connection information
$servername = "localhost";
$username = "student1";
$password = "pass";
$database = "baseball_01";

// Create database connection
$conn = new mysqli($servername, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Connection failed.");
}

echo "Database connected successfully.<br>";

// SQL statement to create the books table
$sql = "CREATE TABLE IF NOT EXISTS suresh_books 
(book_id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(100) NOT NULL,
author VARCHAR(100) NOT NULL,
publication_year INT,
price DECIMAL(6,2),
genre VARCHAR(50)
)";

// Execute the SQL statement
if ($conn->query($sql) === TRUE) {
    echo "Books table created successfully.";
} else {
    echo "Error creating table.";
}

// Close database connection
$conn->close();
?>
</body>
</html>

