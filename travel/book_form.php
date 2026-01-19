<?php
// Connect to the database
$connection = mysqli_connect('localhost', 'root', '', 'travel2');

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize a variable to store the latest booking details
$latest_booking = null;

if (isset($_POST['send'])) {
    // Get form inputs
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $location = mysqli_real_escape_string($connection, $_POST['location']);
    $guests = mysqli_real_escape_string($connection, $_POST['guests']);
    $arrivals = mysqli_real_escape_string($connection, $_POST['arrivals']);
    $leaving = mysqli_real_escape_string($connection, $_POST['leaving']);

    // Insert booking into the database
    $insert_query = "INSERT INTO book_form (name, email, phone, address, location, guests, arrivals, leaving) 
                     VALUES ('$name', '$email', '$phone', '$address', '$location', '$guests', '$arrivals', '$leaving')";

    if (mysqli_query($connection, $insert_query)) {
        // Fetch the latest booking data (assumes `id` is auto-incremented)
        $latest_booking_id = mysqli_insert_id($connection);
        $select_query = "SELECT * FROM book_form WHERE id = $latest_booking_id";
        $result = mysqli_query($connection, $select_query);

        if ($result) {
            $latest_booking = mysqli_fetch_assoc($result);
        }
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        /* Page Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: violet;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        /* Exit Button */
        .exit-button {
            display: block;
            width: 100px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #FF0000;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
        }

        .exit-button:hover {
            background-color: #CC0000;
        }
    </style>
</head>
<body>
    <?php if ($latest_booking): ?>
        <h1>Booking Confirmed</h1>
        <p style="text-align: center; color: white;">Thank you for booking with us, <?= htmlspecialchars($latest_booking['name']) ?>!</p>
        <table>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($latest_booking['email']) ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($latest_booking['phone']) ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?= htmlspecialchars($latest_booking['address']) ?></td>
            </tr>
            <tr>
                <th>Location</th>
                <td><?= htmlspecialchars($latest_booking['location']) ?></td>
            </tr>
            <tr>
                <th>Guests</th>
                <td><?= htmlspecialchars($latest_booking['guests']) ?></td>
            </tr>
            <tr>
                <th>Arrivals</th>
                <td><?= htmlspecialchars($latest_booking['arrivals']) ?></td>
            </tr>
            <tr>
                <th>Leaving</th>
                <td><?= htmlspecialchars($latest_booking['leaving']) ?></td>
            </tr>
        </table>
        <a href="home.php" class="exit-button">Exit</a> <!-- Change "home.php" to the desired URL -->
    <?php else: ?>
        <h1>No Booking Data</h1>
        <form action="" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" required><br>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required><br>

            <label for="location">Select Destination:</label>
            <select id="location" name="location" required>
                <option value="" disabled selected>Choose a destination</option>
                <option value="Dubai">Dubai</option>
                <option value="India">India</option>
                <option value="Japan">Japan</option>
                <option value="Australia">Australia</option>
                <option value="China">China</option>
                <option value="Singapore">Singapore</option>
                <option value="Spain">Spain</option>
                <option value="Canada">Canada</option>
                <option value="Bali">Bali</option>
                <option value="Nepal">Nepal</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="Germany">Germany</option>
            </select><br>

            <label for="guests">Number of Guests:</label>
            <input type="number" id="guests" name="guests" required><br>

            <label for="arrivals">Arrival Date:</label>
            <input type="date" id="arrivals" name="arrivals" required><br>

            <label for="leaving">Leaving Date:</label>
            <input type="date" id="leaving" name="leaving" required><br>

            <button type="submit" name="send">Submit</button>
        </form>
    <?php endif; ?>
</body>
</html>
