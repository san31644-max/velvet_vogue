<?php
session_start();
include 'php/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');

    if ($fullname && $email && $address && $payment_method && !empty($_SESSION['cart'])) {
        // Calculate total
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $qty = isset($item['quantity']) ? intval($item['quantity']) : (isset($item['qty']) ? intval($item['qty']) : 1);
            $price = isset($item['price']) ? floatval($item['price']) : 0;
            $total += $price * $qty;
        }

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, address, payment_method, total, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssd", $fullname, $email, $address, $payment_method, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Insert order items
        $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $qty = isset($item['quantity']) ? intval($item['quantity']) : (isset($item['qty']) ? intval($item['qty']) : 1);
            $product_id = $item['product_id'] ?? $item['id'] ?? 0;
            $product_name = $item['name'] ?? '';
            $size = $item['size'] ?? '';
            $price = isset($item['price']) ? floatval($item['price']) : 0;

            $stmt_items->bind_param("iissdi", $order_id, $product_id, $product_name, $size, $price, $qty);
            $stmt_items->execute();
        }
        $stmt_items->close();

        // Clear cart
        unset($_SESSION['cart']);

        // Redirect to thank you page
        header("Location: thankyou.php");
        exit;
    } else {
        $error = "Please fill all fields and ensure your cart is not empty.";
    }
}

// Calculate subtotal for display
$subtotal = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $qty = isset($item['quantity']) ? intval($item['quantity']) : (isset($item['qty']) ? intval($item['qty']) : 1);
        $price = isset($item['price']) ? floatval($item['price']) : 0;
        $subtotal += $price * $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Checkout - Velvet Vogue</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    /* Navbar styles */
    nav {
      background: #1a2a45; /* dark blue */
      padding: 0.75rem 1.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #d4af37; /* gold */
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    nav .logo {
      font-weight: 700;
      font-size: 1.4rem;
      text-decoration: none;
      color: #d4af37;
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
      margin: 0;
      padding: 0;
    }
    nav ul li a {
      color: #d4af37;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    nav ul li a:hover,
    nav ul li a.active {
      color: #f1c40f; /* bright gold */
    }

    /* Checkout form styles */
    main {
      max-width: 700px;
      margin: 3rem auto 4rem;
      padding: 2rem 3rem;
      background: #1a2a45;
      border-radius: 10px;
      box-shadow: 0 0 15px #d4af37cc;
      color: #f1c40f;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h2 {
      text-align: center;
      color: #d4af37;
      margin-bottom: 2rem;
      font-weight: 900;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    label {
      font-weight: 600;
      color: #d4af37;
      display: block;
      margin-bottom: 0.4rem;
      margin-top: 1.2rem;
      letter-spacing: 0.5px;
    }
    input[type="text"],
    input[type="email"],
    textarea,
    select {
      width: 100%;
      padding: 12px;
      border: 2px solid #d4af37;
      border-radius: 6px;
      font-size: 1rem;
      box-sizing: border-box;
      background: #2a3e6a;
      color: #f1c40f;
      transition: border-color 0.3s ease;
    }
    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #f1c40f;
      background: #3a4f7a;
    }
    textarea {
      resize: vertical;
    }
    button {
      margin-top: 2.5rem;
      width: 100%;
      background: #d4af37;
      color: #1a2a45;
      border: none;
      padding: 15px;
      font-weight: 800;
      font-size: 1.3rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
      letter-spacing: 1px;
    }
    button:hover {
      background: #f1c40f;
    }
    .order-summary {
      margin-top: 2rem;
      font-weight: 700;
      color: #f1c40f;
      font-size: 1.3rem;
      text-align: right;
      border-top: 2px solid #d4af37;
      padding-top: 1rem;
    }
    .error-message {
      color: #e74c3c;
      font-weight: 700;
      margin-top: 1rem;
      text-align: center;
    }
    /* Cart items preview */
    .cart-preview {
      margin-top: 2rem;
      background: #2a3e6a;
      border: 2px solid #d4af37;
      border-radius: 10px;
      padding: 1rem;
      max-height: 250px;
      overflow-y: auto;
    }
    .cart-item {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1rem;
      border-bottom: 1px solid #d4af37aa;
      padding-bottom: 0.5rem;
    }
    .cart-item:last-child {
      border-bottom: none;
    }
    .cart-item img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #d4af37;
      box-shadow: 0 0 8px #d4af37aa;
    }
    .cart-item-details {
      flex-grow: 1;
      color: #f1c40f;
    }
    .cart-item-details strong {
      font-weight: 700;
      display: block;
      font-size: 1rem;
      margin-bottom: 0.2rem;
    }
    .cart-item-details span {
      font-size: 0.9rem;
      color: #d4af37cc;
    }
    .cart-item-price {
      font-weight: 700;
      color: #f1c40f;
      font-size: 1.1rem;
      min-width: 75px;
      text-align: right;
    }
  </style>
</head>
<body>

<nav>
  <a href="index.php" class="logo">Velvet Vogue</a>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="men.php">Men</a></li>
    <li><a href="women.php">Women</a></li>
    <li><a href="kids.php">Kids</a></li>
    <li><a href="cart.php">Cart</a></li>
  </ul>
</nav>

<main>
  <h2>Checkout</h2>

  <?php if (!empty($error)): ?>
    <p class="error-message"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" action="checkout.php" novalidate>
    <label for="fullname">Full Name:</label>
    <input type="text" id="fullname" name="fullname" required value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" />

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />

    <label for="address">Address:</label>
    <textarea id="address" name="address" rows="4" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>

    <label for="payment_method">Payment Method:</label>
    <select id="payment_method" name="payment_method" required>
      <option value="">--Select Payment Method--</option>
      <option value="Cash on Delivery" <?= (($_POST['payment_method'] ?? '') === 'Cash on Delivery') ? 'selected' : '' ?>>Cash on Delivery</option>
      <option value="Credit Card" <?= (($_POST['payment_method'] ?? '') === 'Credit Card') ? 'selected' : '' ?>>Credit Card</option>
      <option value="PayPal" <?= (($_POST['payment_method'] ?? '') === 'PayPal') ? 'selected' : '' ?>>PayPal</option>
    </select>

    <div class="cart-preview" aria-label="Products to be purchased">
      <?php if (!empty($_SESSION['cart'])): ?>
        <?php foreach ($_SESSION['cart'] as $item): ?>
          <?php
            // Determine product image
            $imageSrc = '';
            if (!empty($item['image'])) {
                $imageSrc = 'images/' . htmlspecialchars($item['image']);
            } elseif (!empty($item['product_id']) || !empty($item['id'])) {
                $prodId = $item['product_id'] ?? $item['id'];
                $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
                $stmt->bind_param("i", $prodId);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($row = $res->fetch_assoc()) {
                    $imageSrc = 'images/' . htmlspecialchars($row['image']);
                }
                $stmt->close();
            }
            if (!$imageSrc) $imageSrc = 'images/default-placeholder.png'; // fallback image
          ?>
          <div class="cart-item">
            <img src="<?= $imageSrc ?>" alt="<?= htmlspecialchars($item['name'] ?? 'Product Image') ?>" />
            <div class="cart-item-details">
              <strong><?= htmlspecialchars($item['name'] ?? 'Product') ?></strong>
              <span>Size: <?= htmlspecialchars($item['size'] ?? '-') ?></span><br />
              <span>Quantity: <?= intval($item['quantity'] ?? $item['qty'] ?? 1) ?></span>
            </div>
            <div class="cart-item-price">
              $<?= number_format(floatval($item['price'] ?? 0) * intval($item['quantity'] ?? $item['qty'] ?? 1), 2) ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Your cart is empty.</p>
      <?php endif; ?>
    </div>

    <p class="order-summary">
      Subtotal: $<?= number_format($subtotal, 2) ?>
    </p>

    <button type="submit">Place Order</button>
  </form>
</main>

</body>
</html>
