<?php
$customer_id = $_GET['customer_id'] ?? null;
$room_type = $_GET['room_type'] ?? '';
$price = $_GET['price'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('payment.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
        }

        button, select, input[type="text"], input[type="number"] {
            padding: 10px;
            margin: 10px 0;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        .hidden {
            display: none;
        }

        .upi-img {
            margin: 20px 0;
            width: 250px;
            height: auto;
            border: 1px solid #ccc;
        }

        label {
            text-align: left;
            display: block;
            margin-top: 10px;
        }
    </style>

    <script>
        function showOnlineOptions() {
            document.getElementById('online-options').style.display = 'block';
            document.getElementById('cash-form').style.display = 'none';
        }

        function showCashForm() {
            document.getElementById('online-options').style.display = 'none';
            document.getElementById('cash-form').submit();
        }

        function handleOnlineSelection() {
            const method = document.getElementById('online-method').value;
            document.getElementById('upi-section').style.display = 'none';
            document.getElementById('card-section').style.display = 'none';

            if (method === 'upi') {
                document.getElementById('upi-section').style.display = 'block';
            } else if (method === 'card') {
                document.getElementById('card-section').style.display = 'block';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Choose Payment Method</h2>

        <!-- Cash Payment -->
        <form id="cash-form" action="confirmation.php" method="get">
            <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
            <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
            <input type="hidden" name="price" value="<?php echo $price; ?>">
            <button type="button" onclick="showCashForm()">Pay with Cash</button>
        </form>

        <p>OR</p>

        <!-- Online Payment -->
        <button onclick="showOnlineOptions()">Pay Online</button>

        <div id="online-options" class="hidden">
            <label for="online-method">Select Online Method:</label>
            <select id="online-method" onchange="handleOnlineSelection()">
                <option value="">--Choose--</option>
                <option value="upi">UPI</option>
                <option value="card">Credit/Debit Card</option>
            </select>

            <!-- UPI Section -->
            <div id="upi-section" class="hidden">
                <img src="qr.png" alt="UPI QR Code" class="upi-img"><br>
                <form action="confirmation.php" method="get">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <button type="submit">After Scanning, Click Here</button>
                </form>
            </div>

            <!-- Card Section -->
            <div id="card-section" class="hidden">
                <form action="confirmation.php" method="get">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
                    <input type="hidden" name="price" value="<?php echo $price; ?>">

                    <label>Card Number</label>
                    <input type="text" name="card_number" placeholder="XXXX-XXXX-XXXX-XXXX" required>

                    <label>Expiry Date</label>
                    <input type="text" name="expiry" placeholder="MM/YY" required>

                    <label>CVV</label>
                    <input type="number" name="cvv" placeholder="123" required>

                    <button type="submit">Confirm Payment</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
