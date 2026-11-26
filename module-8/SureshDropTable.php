<?php
/*
Suresh Shrestha
Module 8.2 Assignment
11/25/2026

Description: This program connects to the baseball_01
database using MySQLi and drops the suresh_books table.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop Books Table</title>
</head>
<body>

<h1>Drop Books Table</h1>

<?php
// Create database connection
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

// Check database connection
if ($conn->connect_error) {
    die("Connection failed.");
}

echo "Database connected successfully.<br>";

// SQL statement to drop the table
$sql = "DROP TABLE IF EXISTS suresh_books";

// Execute the SQL statement
if ($conn->query($sql) === TRUE) {
    echo "Books table dropped successfully.";
} else {
    echo "Error dropping table.";
}

// Close database connection
$conn->close();
?>

</body>
</html>