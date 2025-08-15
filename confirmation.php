<?php
$customer_id = $_GET['customer_id'] ?? 'N/A';
$room_type = $_GET['room_type'] ?? 'N/A';
$price = $_GET['price'] ?? 'N/A';

// Determine payment mode
if (isset($_GET['card_number'])) {
    $payment_mode = 'Credit/Debit Card';
} elseif (isset($_GET['cvv'])) {
    $payment_mode = 'Credit/Debit Card';
} elseif (isset($_GET['upi'])) {
    $payment_mode = 'UPI';
} elseif ($_SERVER["HTTP_REFERER"] && strpos($_SERVER["HTTP_REFERER"], "payment.php") !== false) {
    $payment_mode = 'Cash or Online (Selected)';
} else {
    $payment_mode = 'Unknown';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('room.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .confirmation-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            max-width: 450px;
            text-align: center;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 15px;
            color: #28a745;
        }

        p {
            font-size: 18px;
            margin: 10px 0;
        }

        .highlight {
            font-weight: bold;
            color: #333;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="confirmation-box">
        <h1>Booking Confirmed!</h1>

        <p><span class="highlight">Customer ID:</span> <?php echo htmlspecialchars($customer_id); ?></p>
        <p><span class="highlight">Room Type:</span> <?php echo htmlspecialchars($room_type); ?></p>
        <p><span class="highlight">Price:</span> ₹<?php echo htmlspecialchars($price); ?></p>
        <p><span class="highlight">Payment Mode:</span> <?php echo htmlspecialchars($payment_mode); ?></p>

        <a href="index.html" class="back-btn">Back to Home</a>
    </div>
</body>
</html>
