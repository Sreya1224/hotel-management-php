<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['delete'])) {
    $customer_id = $_GET['delete'];
    $delete_sql = "DELETE FROM customer_info WHERE customer_id = $customer_id";
    $conn->query($delete_sql);

    $delete_booking_sql = "DELETE FROM bookings WHERE customer_id = $customer_id";
    $conn->query($delete_booking_sql);

    header("Location: customer_info.php");
}

$sql = "SELECT * FROM customer_info";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Information</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
            font-size: 3em;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffffcc;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        table, th, td {
            border: 1px solid #999;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        td {
            background-color: #f9f9f9;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
        }
        .button {
            padding: 8px 14px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .delete {
            background-color: #e74c3c;
        }
        .update {
            background-color: #2ecc71;
        }
        .delete:hover {
            background-color: #c0392b;
        }
        .update:hover {
            background-color: #27ae60;
        }
        .back-button {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        .back-button input {
            padding: 15px 30px;
            font-size: 18px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .back-button input:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Customer Information</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Room Number</th>
            <th>Action</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['customer_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td><?php echo $row['room_number']; ?></td>
                    <td>
                        <a href="customer_info.php?delete=<?php echo $row['customer_id']; ?>" class="button delete">Delete</a>
                        <a href="update_customer.php?customer_id=<?php echo $row['customer_id']; ?>" class="button update">Update</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No customer records found</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="back-button">
        <form action="index.html">
            <input type="submit" value="Go Back to Menu">
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>
