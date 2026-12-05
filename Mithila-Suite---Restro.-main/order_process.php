<?php
// Database connection
$servername = "localhost";
$username = "root";   // change if needed
$password = "";       // change if needed
$dbname = "food_order_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$order_items = $_POST['order_items'];
$total_price = $_POST['total_price'];
$customer_name = $_POST['customer_name'];
$customer_contact = $_POST['customer_contact'];
$customer_address = $_POST['customer_address'];
$customer_message = $_POST['customer_message'];

// Insert into DB
$sql = "INSERT INTO orders (order_items, total_price, customer_name, customer_contact, customer_address, customer_message) 
        VALUES ('$order_items', '$total_price', '$customer_name', '$customer_contact', '$customer_address', '$customer_message')";

if ($conn->query($sql) === TRUE) {
  echo "<h2 style='color:orangered'>✅ Order Placed Successfully!</h2>";
  echo "<p><strong>Items:</strong> $order_items</p>";
  echo "<p><strong>Total Price:</strong> Rs.$total_price</p>";
  echo "<p><strong>Name:</strong> $customer_name</p>";
  echo "<p><strong>Contact:</strong> $customer_contact</p>";
  echo "<p><strong>Address:</strong> $customer_address</p>";
  echo "<p><strong>Message:</strong> $customer_message</p>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
