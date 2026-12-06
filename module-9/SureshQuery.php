
<?php
/*
Suresh Shrestha
Module 9.2 Assignment
12/4/2026

Description: This program uses MySQLi to search
for books based on user input.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Books</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
        }

        h1 {
            color: darkblue;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            background-color: white;
        }

        th, td {
            border: 1px solid gray;
            padding: 10px;
        }

        th {
            background-color: darkblue;
            color: white;
        }

        input, button {
            padding: 10px;
        }
    </style>
</head>

<body>

<h1>Search Books</h1>

<!-- Search form -->
<form method="POST">
    <label for="title">Enter Book Title:</label>
    <input type="text" id="title" name="title" required>
    <button type="submit" name="search">Search</button>
</form>

<?php

// Check if the search button was clicked
if (isset($_POST["search"])) {

    // Create database connection
    $conn = new mysqli("localhost", "student1",
                       "pass", "baseball_01");

    // Check database connection
    if ($conn->connect_error) {
        die("Connection failed.");
    }

    // Get user input
    $title = "%" . trim($_POST["title"]) . "%";

    // Prepare and execute SQL statement
    $sql = "SELECT * FROM suresh_books WHERE title LIKE ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $title);
    $stmt->execute();

    // Get search results
    $result = $stmt->get_result();

    // Display matching records
    if ($result->num_rows > 0) {

        echo "<table>";
        echo "<tr>
                <th>Book ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Publication Year</th>
                <th>Price</th>
                <th>Genre</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";

            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars((string)$value) . "</td>";
            }

            echo "</tr>";
        }

        echo "</table>";
        echo "<p>Total records: " . $result->num_rows . "</p>";

    } else {
        echo "<p>No matching books found.</p>";
    }

    // Close statement and database connection
    $stmt->close();
    $conn->close();
}
?>

<p><a href="SureshIndex.php">Back to Home</a></p>

</body>
</html>
