<?php
include 'db_connection.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form inputs
    if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
        die("Please fill all fields.");
    }

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Signup successful! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . $conn->error; // Show detailed SQL error
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        /* Style for the signup page */
        body {
            margin: 0;
            padding: 0;
            background-color: blue; /* Set background color to blue */
            color: white; /* Text color for better contrast */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full viewport height */
        }

        .container {
            width: 400px;
            padding: 20px;
            background-color: white; /* Container background */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center; /* Center-align content */
        }

        h1 {
            color: blue; /* Match heading color with the page theme */
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: blue; /* Label text color */
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid blue;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: darkblue;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Signup</h1>
        <form action="signup.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" name="username" placeholder="Enter your username" required><br>
            
            <label for="email">Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required><br>
            
            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Enter your password" required><br>
            
            <button type="submit">Signup</button>
        </form>
    </div>
</body>
</html>
