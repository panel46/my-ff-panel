<?php

// Database connection.
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "database_name";

// Create connection.
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection.
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch all orders.
$sql = "SELECT * FROM orders";
$result = $conn->query($sql);

// Start HTML output.
echo '<!DOCTYPE html>'; 
echo '<html>'; 
echo '<head>'; 
echo '<title>Admin Panel - Orders</title>'; 
echo '<link rel="stylesheet" type="text/css" href="styles.css">'; // Link to your CSS file for styling
echo '</head>'; 
echo '<body>'; 
echo '<h1>Orders</h1>'; 

echo '<table>'; 
echo '<tr><th>Order ID</th><th>Customer Name</th><th>Product</th><th>Quantity</th><th>Total Price</th></tr>';

if ($result->num_rows > 0) {
    // Output data of each row.
    while($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row["order_id"] . '</td>';
        echo '<td>' . $row["customer_name"] . '</td>';
        echo '<td>' . $row["product"] . '</td>';
        echo '<td>' . $row["quantity"] . '</td>';
        echo '<td>' . $row["total_price"] . '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5">No orders found</td></tr>';
}

echo '</table>';

echo '</body>'; 
echo '</html>'; 

// Close connection.
$conn->close();
?>