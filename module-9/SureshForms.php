<?php
/*
Suresh Shrestha
Module 9.2 Assignment
12/4/2026

Description: This program uses mySQLi to add a new book record to the 
suresh_books table based on user form input. 
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Book</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
        }

        h1 {
            color: darkblue;
        }

        form {
            width: 350px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 8px;
        }

        button {
            background-color: darkblue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<h1>Add New Book</h>
<!-- Create book entry form --> 
 <form method="post">
    <label>Book Title:</label><br>
    <input type="text" name="title" maxlength="100" required><br>

    <label>Author:</label><br>
    <input type="text" name="author" maxlength="100" required><br>

    <label>Publication Year:</label><br>
    <input type="number" name="year" min="1" max="2026" required><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01"
           min="0" max="9999.99" required><br>

    <label>Genre:</label><br>
    <input type="text" name="genre" maxlength="50" required><br>

    <button type="submit" name="add">Add Book</button>

</form>

<?php

// Check if the form has been submitted
if (isset($_POST["add"])) {

    // Create database connection
    $conn = new mysqli("localhost", "student1",
                       "pass", "baseball_01");

    // Check database connection
    if ($conn->connect_error) {
        die("Connection failed.");
    }

    // Retrieve user input
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $year = $_POST["year"];
    $price = $_POST["price"];
    $genre = trim($_POST["genre"]);

    // Prepare SQL statement
    $sql = "INSERT INTO suresh_books
            (title, author, publication_year, price, genre)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Bind user input
    $stmt->bind_param("ssids", $title, $author,
                      $year, $price, $genre);

    // Execute SQL statement
    if ($stmt->execute()) {
        echo "<p style='color:green;'>
              Book added successfully!</p>";
    } else {
        echo "<p style='color:red;'>
              Error adding book.</p>";
    }

    // Close statement and database connection
    $stmt->close();
    $conn->close();
}
?>

<p><a href="SureshIndex.php">Back to Home</a></p>

</body>
</html>
        