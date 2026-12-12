<?php
/*
Suresh Shrestha
Module 10.2 Assignment
12/11/2026

Description: This program receives student information, converts it into JSON format, and displays the result
or an error message.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JSON Result</title>
     <link rel="stylesheet" href="SureshStyle.css">
    
</head>
<body>
<div class="container">
    <h1>Student Registration Result</h1>

    <?php
    // Check whether the form was submitted
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Store the submitted data in an array
        $studentData = array(
            "firstName" => $_POST["firstName"] ?? "",
            "lastName" => $_POST["lastName"] ?? "",
            "email" => $_POST["email"] ?? "",
            "phone" => $_POST["phone"] ?? "",

            "age" => $_POST["age"] ?? "",
            "dateOfBirth" => $_POST["dateOfBirth"] ?? "",
            "degreeProgram" => $_POST["degreeProgram"] ?? "",
            "enrollmentStatus" => $_POST["enrollmentStatus"] ?? ""
        );

        // Check for empty or invalid fields
        if (in_array("", $studentData, true) ||
            !filter_var($studentData["email"], FILTER_VALIDATE_EMAIL) ||
            !filter_var($studentData["age"], FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1, "max_range" => 120]])) {

            echo '<p class="error">Error: Please enter valid information in all fields.</p>';
        } else {
            // Convert age into an integer
            $studentData["age"] = (int)$studentData["age"];

            // Convert the array into JSON format
            $jsonData = json_encode($studentData, JSON_PRETTY_PRINT);

             // Check whether JSON encoding was successful
            if ($jsonData !== false) {

                echo '<h2 class="success">Registration Successful!</h2>';
                echo '<h3>JSON Output</h3>';
                echo '<pre>' . htmlspecialchars($jsonData) . '</pre>';
            } else {
                echo '<p class="error">Error: JSON encoding failed. </p>';
            }
        }
    } else {
        // Display an error if the form was not submitted
        echo '<p class="error">Error: Please submit the registration form. </p>';
    }

    ?>
    <a href="SureshJSON.php">Back to Registration Form</a>

</div>
</body>
</html>


