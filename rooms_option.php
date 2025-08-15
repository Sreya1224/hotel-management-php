<?php
$customer_id = $_GET['customer_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Room Option</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('room.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .popup {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            font-size: 26px;
            color: #333;
        }

        .room-option {
            background: #f0f0f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .room-option h3 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }

        .room-option p {
            margin: 10px 0;
            font-size: 16px;
        }

        .room-option button {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .room-option button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="popup">
        <h2>Select One of the Following to Proceed with Payment</h2>

        <div class="room-option">
            <h3>Room for 2 Persons</h3>
            <p>Price: ₹2000</p>
            <form action="payment.php" method="get">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="room_type" value="2_person">
                <input type="hidden" name="price" value="2000">
                <button type="submit">Select</button>
            </form>
        </div>

        <div class="room-option">
            <h3>Room for 3 Persons</h3>
            <p>Price: ₹2500</p>
            <form action="payment.php" method="get">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="room_type" value="3_person">
                <input type="hidden" name="price" value="2500">
                <button type="submit">Select</button>
            </form>
        </div>

        <div class="room-option">
            <h3>Room for 4 Persons</h3>
            <p>Price: ₹3000</p>
            <form action="payment.php" method="get">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="room_type" value="4_person">
                <input type="hidden" name="price" value="3000">
                <button type="submit">Select</button>
            </form>
        </div>
    </div>
</body>
</html>
