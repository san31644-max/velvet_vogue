<?php
include 'db.php';
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE id=$id LIMIT 1");
echo json_encode($result->fetch_assoc());
?>
