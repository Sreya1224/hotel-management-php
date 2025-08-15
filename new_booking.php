<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $room_number = $_POST['room_number'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];

    $sql = "INSERT INTO customer_info (name, age, gender, room_number) 
            VALUES ('$name', $age, '$gender', $room_number)";

    if ($conn->query($sql) === TRUE) {
        $customer_id = $conn->insert_id;

        $sql_booking = "INSERT INTO bookings (customer_id, room_number, check_in_date, check_out_date) 
                        VALUES ($customer_id, $room_number, '$check_in_date', '$check_out_date')";

        if ($conn->query($sql_booking) === TRUE) {
            // Redirect to payment.php after successful booking
            header("Location: rooms_option.php?customer_id=$customer_id");

            exit();
        } else {
            echo "Booking Error: " . $conn->error;
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking</title>
    <style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: Arial, sans-serif;
        background-image: url('hotel4.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background-color: rgba(255, 255, 255, 0.85);
        padding: 30px 20px;
        border-radius: 10px;
        text-align: center;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    }
    h1 {
        font-size: 32px;
        margin-bottom: 20px;
    }
    label {
        display: block;
        font-size: 18px;
        margin-top: 10px;
        text-align: left;
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }
    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
        margin-top: 15px;
    }
    input[type="submit"]:hover {
        background-color: #45a049;
    }
    .back-button {
        margin-top: 20px;
    }
    .back-button a {
        background-color: #f44336;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
    }
    .back-button a:hover {
        background-color: #e53935;
    }
</style>
</head>
<body>
    <div class="container">
        <h1>New Booking</h1>

        
            <form action="new_booking.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required><br><br>

                <label for="age">Age:</label>
                <input type="number" id="age" name="age" required><br><br>

                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select><br><br>

                <label for="room_number">Room Number:</label>
                <input type="number" id="room_number" name="room_number" required><br><br>

                <label for="check_in_date">Check-In Date:</label>
                <input type="date" id="check_in_date" name="check_in_date" required><br><br>

                <label for="check_out_date">Check-Out Date:</label>
                <input type="date" id="check_out_date" name="check_out_date" required><br><br>

                <input type="submit" value="Register">
            </form>
        

        <div class="back-button">
            <a href="index.html">Go Back to Menu</a>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
