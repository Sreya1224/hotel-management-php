<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Services</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 40px 20px;
    background-image: url('hotel5.jpg'); 
    background-size: cover;
    background-position: center;
    color: #fff;
}

h1 {
    text-align: center;
    font-size: 40px;
    color: #ffe5b4;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 30px 0;
    background-color: rgba(78, 52, 46, 0.85); 
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
}

th, td {
    border: 1px solid #d2b48c;
    text-align: left;
    padding: 12px;
    color: #f5f5dc;
}

th {
    background-color: rgba(210, 180, 140, 0.9);
    color: #3b2b20;
    font-size: 18px;
}

tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.05);
}

.button {
    text-align: center;
    margin-top: 30px;
}

input[type="submit"] {
    background-color: #a0522d;
    color: white;
    padding: 12px 24px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
    transition: background-color 0.3s;
}

input[type="submit"]:hover {
    background-color: #8b4513;
}

    </style>
</head>
<body>
    <h1>Room Services</h1>

    <table>
        <tr>
            <th>Number of Beds</th>
            <th>Technology Used</th>
            <th>Food Menu</th>
            <th>Delivery Timings</th>
            <th>Cost per Bed</th>
            <th>Facilities</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Smart TV</td>
            <td>Continental Breakfast</td>
            <td>7:00 AM - 10:00 AM</td>
            <td>$100</td>
            <td>AC, Free Wi-Fi</td>
        </tr>
        <tr>
            <td>2</td>
            <td>High-Speed Internet</td>
            <td>Full Course Meal</td>
            <td>12:00 PM - 3:00 PM</td>
            <td>$180</td>
            <td>AC, Geyser, Mini Fridge</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Projector</td>
            <td>Buffet Dinner</td>
            <td>7:00 PM - 10:00 PM</td>
            <td>$250</td>
            <td>AC, Geyser, Room Service</td>
        </tr>
        <tr>
            <td>1</td>
            <td>Smart Lighting</td>
            <td>Breakfast Buffet</td>
            <td>7:00 AM - 11:00 AM</td>
            <td>$120</td>
            <td>AC, Complimentary Snacks</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Flat Screen TV</td>
            <td>Italian Cuisine</td>
            <td>12:00 PM - 3:30 PM</td>
            <td>$200</td>
            <td>AC, Free Wi-Fi, Minibar</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Virtual Reality Setup</td>
            <td>Seafood Platter</td>
            <td>6:00 PM - 9:00 PM</td>
            <td>$300</td>
            <td>AC, Hot Tub, Spa Access</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Wireless Charging</td>
            <td>Healthy Meal Options</td>
            <td>7:00 AM - 10:00 AM</td>
            <td>$150</td>
            <td>AC, Gym Access</td>
        </tr>
        <tr>
            <td>1</td>
            <td>Smart Home Device</td>
            <td>Dessert Menu</td>
            <td>All Day</td>
            <td>$90</td>
            <td>AC, Coffee Machine</td>
        </tr>
    </table>

    <div class="button">
        <form action="index.html">
            <input type="submit" value="Go Back to Menu">
        </form>
    </div>
</body>
</html>
