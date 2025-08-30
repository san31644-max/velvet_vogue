<?php
session_start();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'], $data['name'], $data['size'], $data['price'], $data['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$id = $data['id'];
$name = $data['name'];
$size = $data['size'];
$price = floatval($data['price']);
$quantity = intval($data['quantity']);

if ($quantity < 1) $quantity = 1;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

//unique key for product + size
$key = $id . '_' . $size;

if (isset($_SESSION['cart'][$key])) {
    // If already in cart, increase quantity
    $_SESSION['cart'][$key]['quantity'] += $quantity;
} else {
    // Add new product to cart
    $_SESSION['cart'][$key] = [
        'id' => $id,
        'name' => $name,
        'size' => $size,
        'price' => $price,
        'quantity' => $quantity
    ];
}

echo json_encode(['success' => true]);
