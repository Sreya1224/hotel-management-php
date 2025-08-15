<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];

    // Fetch the customer's current information
    $sql = "SELECT * FROM customer_info WHERE customer_id = $customer_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $room_number = $_POST['room_number'];

    // Update the customer's information
    $update_sql = "UPDATE customer_info SET name='$name', age=$age, gender='$gender', room_number='$room_number' WHERE customer_id=$customer_id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: customer_info.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer Information</title>
</head>
<body>
    <h1>Update Customer Information</h1>

    <form action="update_customer.php" method="post">
        <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id']; ?>">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $customer['name']; ?>" required><br><br>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="<?php echo $customer['age']; ?>" required><br><br>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="male" <?php if ($customer['gender'] == 'male') echo 'selected'; ?>>Male</option>
            <option value="female" <?php if ($customer['gender'] == 'female') echo 'selected'; ?>>Female</option>
            <option value="other" <?php if ($customer['gender'] == 'other') echo 'selected'; ?>>Other</option>
        </select><br><br>

        <label for="room_number">Room Number:</label>
        <input type="text" id="room_number" name="room_number" value="<?php echo $customer['room_number']; ?>" required><br><br>

        <input type="submit" value="Update">
    </form>

    <br>
    <form action="customer_info.php">
        <input type="submit" value="Go Back to Customer Info">
    </form>
</body>
</html>
