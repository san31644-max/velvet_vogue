<?php
session_start();
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['key'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$key = $data['key'];

if (isset($_SESSION['cart'][$key])) {
    unset($_SESSION['cart'][$key]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Item not found']);
}
