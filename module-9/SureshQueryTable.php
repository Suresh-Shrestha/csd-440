<?php
/*
Suresh Shrestha
Module 8.2 Assignment
11/25/2026
Description: This program retrieves book records.
*/

// create database connection
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

// Check database connection
if ($conn->connect_error) {
    die("Connection failed.");
}

// Retrieve all book records
$sql = "SELECT * FROM suresh_books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Query Books Table</title>
</head>
<body>

<h1>Query Books Table</h1>

<p>Database connected successfully.</p>

<table border="1" cellpadding="8">
    <tr>
        <th>Book ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Publication Year</th>
        <th>Price</th>
        <th>Genre</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row["book_id"]; ?></td>
        <td><?php echo htmlspecialchars($row["title"]); ?></td>
        <td><?php echo htmlspecialchars($row["author"]); ?></td>
        <td><?php echo $row["publication_year"]; ?></td>
        <td><?php echo $row["price"]; ?></td>
        <td><?php echo htmlspecialchars($row["genre"]); ?></td>
    </tr>
    <?php } ?>

</table>

<p>Total records: <?php echo $result->num_rows; ?></p>

<?php
// Close database connection
$conn->close();
?>

</body>
</html>