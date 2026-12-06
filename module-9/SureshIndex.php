<?php
/*
Suresh Shrestha
Module 9.2 Assignment
12/2/2026

Description: This program creates an index page with links to 
all book management PHP programs.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
        }

        .container {
            width: 500px;
            max-width: 90%;
            margin: 50px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
        }

        h1 {
            color: darkblue;
        }

        a {
            display: block;
            background-color: darkblue;
            color: white;
            padding: 12px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background-color: steelblue;
        }
        </style>
        </head>
        
        <body>
        <div class="container">
            <h1>Book Management System</h1>
            <p>Welcome to the Book Management System.</p>
            <h2>Module 9 programs</h2>
            <a href="SureshQuery.php">Search Books</a>
            <a href="SureshForms.php">Add New Book</a>
            
            <h2>Module 8 Programs</h2>
            <a href="SureshCreateTable.php">Create Books Table</a>
            <a href="SureshPopulateTable.php">Populate Books Table</a>
            <a href="SureshQueryTable.php">Display All Books</a>

            <a href="SureshDropTable.php" onclick="return confirm('Are you sure you want to drop the table?');">Drop books Table</a>
        </div>
        </body>
        </html>
