<?php
/*
Suresh Shrestha
Module - 10.2 Assignment
12/9/2026

Description: This program creates a student registration form 
that collects eight different fields of data and submits the 
information to a PHP response program.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student registration Form</title>
     <link rel="stylesheet" href="SureshStyle.css">
</head>
<body>

    <div class="container">
        <h1>Student Registration Form</h1>

        <!-- Submit student information to the PHP response file -->
        <form action="SureshJSONResponse.php" method="POST">

        <!-- First name -->
        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" required>

        <!-- Last name --> 
        <label for="lastName">Last Name:</label>
        <input type="text" id="lastName"
               name="lastName" required>

        <!-- Email address --> 
        <label for="email">Email Address:</label>
        <input type="email" id="email"
               name="email" required>

        <!-- Phone number --> 
        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone"
               name="phone" required>

        <!-- Age --> 
        <label for="age">Age:</label>
        <input type="number" id="age"
               name="age" min="1" max="120" required>

        <!-- Date of birth --> 
        <label for="dateOfBirth">Date of Birth:</label>
        <input type="date" id="dateOfBirth"
               name="dateOfBirth" required>

        <!-- Degree program -->
        <label for="degreeProgram">Degree Program:</label>

        <select id="degreeProgram"
                name="degreeProgram" required>

            <option value="">Select a program</option>
            <option value="Software Development">
                Software Development
            </option>
            <option value="Computer Science">
                Computer Science
            </option>
            <option value="Information Technology">
                Information Technology
            </option>
            <option value="Cybersecurity">
                Cybersecurity
            </option>
            <option value="Business Administration">
                Business Administration
            </option>

        </select>

        <!-- Enrollment status -->
        <label>Enrollment Status:</label>

        <div class="radio-group">
            <input type="radio" id="fullTime"
                   name="enrollmentStatus"
                   value="Full-time" required>
            <label for="fullTime">
                Full-time
            </label>

            <input type="radio" id="partTime"
                   name="enrollmentStatus"
                   value="Part-time">
            <label for="partTime">
                Part-time
            </label>
        </div>

        <button type="submit">Submit Registration</button>

    </form>

</div>

</body>
</html>

