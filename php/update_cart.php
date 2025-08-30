<?php
session_start();
header('Content-Type:application/json');
$cart = &$_SESSION['cart'];
$data = json_decode(file_get_contents('php://input'), true);

if(!isset($data['key']) || !isset($cart[$data['key']])){
  echo json_encode(['success'=>false]);
  exit;
}

$item = &$cart[$data['key']];

if(!empty($data['remove'])){
  unset($cart[$data['key']]);
} else {
  $delta = (int)$data['delta'];
  $item['quantity'] += $delta;
  if($item['quantity'] < 1){
    unset($cart[$data['key']]);
  }
}

// Recalculate subtotal and grand total
$newQty = $item['quantity'] ?? 0;
$newSubtotal = number_format(($item['price'] * $newQty), 2);
$newTotal = 0;
foreach($cart as $i) $newTotal += $i['price'] * $i['quantity'];
$newTotal = number_format($newTotal, 2);

echo json_encode([
  'success'=>true,
  'newQty'=>$newQty,
  'newSubtotal'=>$newSubtotal,
  'newTotal'=>$newTotal
]);
