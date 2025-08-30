<?php
include 'db.php';

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];
$size = $_POST['size'];

$image = $_FILES['image'];
$imageName = basename($image['name']);
$imagePath = "../images/" . $imageName;

if (move_uploaded_file($image['tmp_name'], $imagePath)) {
  $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category, size) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssdsss", $name, $description, $price, $imageName, $category, $size);
  if ($stmt->execute()) {
    echo "Product added successfully!";
  } else {
    echo "Error: " . $stmt->error;
  }
} else {
  echo "Failed to upload image.";
}
?>
