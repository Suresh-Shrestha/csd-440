<?php
/*
Suresh Shrestha
Module 8.2 Assignment
11/24/2026
Description: this program connects to the baseball_01
database using MySQLi and inserts five book records
into the suresh_books table. 
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Populate Books Table</titl>
</head>
<body>

<h1>Populate Books Table</h1>

<?php
// Database connection information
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

// SQL statement to insert book records
$sql = "INSERT INTO suresh_books(title, author, publication_year, price, genre)
VALUES
('Atomic Habits', 'James Clear', 2018, 19.99, 'Self-help'),
('Rich Dad Poor Dad', 'Robert Kiyosaki', 1997, 15.99, 'Finance'),
('The Power of Habit', 'Charles Duhigg', 2012, 18.99, 'Self-help'),
('The Alchemist', 'Paulo Coelho', 1988, 14.99, 'Fiction'),
('Clean Code', 'Robert Martin', 2008, 39.99, 'Programming')";

// Execute the SQL statement
if ($conn->query($sql) === TRUE) {
    echo "Five book records inserted successfully.";
} else {
    echo "Error inserting records.";
}

// Close database connection
$conn->close();
?>

</body>
</html>