<?php
session_start();
include 'php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $address = $_POST['address'];
  $payment = $_POST['payment'];
  $total = $_POST['total'];

  // Insert order
  $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, address, payment_method, total) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssd", $name, $email, $address, $payment, $total);
  $stmt->execute();
  $orderId = $stmt->insert_id;

  // Insert each item
  foreach ($_SESSION['cart'] as $item) {
    $pname = $item['name'];
    $pid = $item['id'];
    $psize = $item['size'];
    $pprice = $item['price'];
    $pqty = $item['quantity'];

    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("iissdi", $orderId, $pid, $pname, $psize, $pprice, $pqty);
    $stmt2->execute();
  }

  // Clear cart
  unset($_SESSION['cart']);

  header("Location: thankyou.php");
  exit;
}
?>
