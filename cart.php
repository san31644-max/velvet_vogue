<?php
session_start();
include 'php/db.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cartItems = &$_SESSION['cart'];

// Handle remove (via GET - you might want to move this to POST in production)
if (isset($_GET['remove'])) {
    unset($cartItems[$_GET['remove']]);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Velvet Vogue | Shopping Cart</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
<style>
  /* Reset */
  *, *::before, *::after {
    box-sizing: border-box;
  }

  body {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #0d1a2a;
    color: #f7f1e3;
    min-height: 100vh;
  }

  /* Navbar */
  nav {
    position: sticky;
    top: 0;
    background: linear-gradient(90deg, #0b1430, #192b55);
    display: flex;
    align-items: center;
    padding: 0.75rem 2rem;
    box-shadow: 0 3px 10px rgb(0 0 0 / 0.7);
    z-index: 1000;
  }
  nav .logo {
    font-size: 1.6rem;
    font-weight: 700;
    color: #d4af37;
    text-decoration: none;
    letter-spacing: 2px;
    margin-right: 3rem;
    text-shadow: 0 0 8px #b89525;
  }
  nav ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    flex-grow: 1;
  }
  nav ul li {
    margin-right: 1.8rem;
  }
  nav ul li a {
    color: #f7f1e3;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: color 0.3s ease;
    padding: 0.3rem 0;
  }
  nav ul li a:hover {
    color: #d4af37;
    text-shadow: 0 0 6px #d4af37;
  }
  nav .icons a {
    color: #f7f1e3;
    font-size: 1.4rem;
    margin-left: 1.5rem;
    transition: color 0.3s ease;
  }
  nav .icons a:hover {
    color: #d4af37;
    text-shadow: 0 0 6px #d4af37;
  }

  /* Main container */
  .container {
    max-width: 1100px;
    margin: 3rem auto;
    padding: 0 1.5rem 4rem;
  }

  h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #d4af37;
    margin-bottom: 2rem;
    text-shadow: 0 0 8px #b89525;
  }

  /* Cart Table */
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
  }
  thead th {
    background: #20355c;
    color: #d4af37;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 1rem 1rem 1rem 1.5rem;
    border-radius: 10px 10px 0 0;
    text-align: left;
  }
  thead th:nth-child(2),
  thead th:nth-child(3),
  thead th:nth-child(4),
  thead th:nth-child(5),
  thead th:nth-child(6) {
    text-align: center;
  }

  tbody tr {
    background: #1a2b4c;
    border-radius: 10px;
    box-shadow: 0 4px 10px #00000080;
    transition: background 0.3s ease;
  }
  tbody tr:hover {
    background: #264277;
  }
  tbody td {
    padding: 1rem 1rem 1rem 1.5rem;
    vertical-align: middle;
    color: #f7f1e3;
    border: none;
  }
  tbody td:nth-child(2),
  tbody td:nth-child(3),
  tbody td:nth-child(4),
  tbody td:nth-child(5),
  tbody td:nth-child(6) {
    text-align: center;
  }

  tbody td img {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 0 6px #b89525cc;
  }

  /* Quantity buttons */
  .qty-btn {
    background: #d4af37;
    border: none;
    color: #102543;
    font-weight: 700;
    font-size: 1.2rem;
    padding: 0 12px;
    border-radius: 6px;
    cursor: pointer;
    user-select: none;
    margin: 0 8px;
    box-shadow: 0 0 8px #b89525;
    transition: background 0.3s ease;
  }
  .qty-btn:hover {
    background: #b89525;
  }
  .qty-display {
    font-weight: 700;
    font-size: 1.15rem;
    color: #f7f1e3;
    min-width: 28px;
    display: inline-block;
    text-align: center;
  }

  /* Delete button */
  .delete-btn {
    background: transparent;
    border: 2px solid #d4af37;
    color: #d4af37;
    font-size: 1.3rem;
    padding: 8px 12px;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 0 8px #d4af37aa;
    transition: all 0.3s ease;
  }
  .delete-btn:hover {
    background: #d4af37;
    color: #102543;
    box-shadow: 0 0 14px #f2d164;
  }

  /* Total row */
  .total-row td {
    font-weight: 800;
    font-size: 1.4rem;
    color: #d4af37;
    padding: 1.3rem 1.5rem;
    text-align: right;
  }
  .total-row td:last-child {
    text-align: center;
  }

  /* Checkout button */
  .checkout-btn {
    background: linear-gradient(45deg, #d4af37, #b89525);
    color: #102543;
    border: none;
    padding: 1rem 3rem;
    font-size: 1.3rem;
    font-weight: 800;
    border-radius: 12px;
    display: block;
    margin: 3rem auto 0;
    cursor: pointer;
    box-shadow: 0 0 20px #f2d164;
    text-align: center;
    text-decoration: none;
    transition: background 0.3s ease;
    max-width: 280px;
  }
  .checkout-btn:hover {
    background: linear-gradient(45deg, #b89525, #f2d164);
    box-shadow: 0 0 28px #f9e67a;
  }

  /* Responsive */
  @media (max-width: 850px) {
    nav ul {
      display: none;
    }
    nav .icons {
      margin-left: auto;
    }
    table {
      font-size: 0.9rem;
    }
    .qty-btn {
      margin: 0 4px;
      padding: 0 8px;
      font-size: 1rem;
    }
    .qty-display {
      font-size: 1rem;
      min-width: 22px;
    }
  }
  @media (max-width: 600px) {
    .container {
      margin: 2rem 1rem;
      padding: 0;
    }
    table thead {
      display: none;
    }
    table, tbody, tr, td {
      display: block;
      width: 100%;
    }
    tbody tr {
      margin-bottom: 1.5rem;
      background: #1a2b4c;
      padding: 1rem 1rem 1rem 1rem;
      border-radius: 12px;
      box-shadow: 0 4px 10px #000000cc;
    }
    tbody td {
      text-align: right;
      padding-left: 50%;
      position: relative;
      font-size: 1rem;
    }
    tbody td::before {
      content: attr(data-label);
      position: absolute;
      left: 1rem;
      width: 45%;
      padding-left: 10px;
      font-weight: 700;
      color: #d4af37;
      text-align: left;
    }
    tbody td img {
      position: relative;
      left: 0;
      margin-bottom: 10px;
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 0 6px #b89525cc;
    }
    .qty-btn {
      padding: 0 10px;
    }
  }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="logo">Velvet Vogue</a>
  <ul>
    <li><a href="men.php">Men</a></li>
    <li><a href="women.php">Women</a></li>
    <li><a href="kids.php">Kids</a></li>
    <li><a href="new-arrivals.php">New Arrivals</a></li>
  </ul>
  <div class="icons">
    <a href="login.php" title="Login / Account"><i class="fa-solid fa-user"></i></a>
    <a href="cart.php" title="View Cart"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</nav>

<div class="container" role="main" aria-label="Shopping Cart">
  <h1>Your Cart</h1>

  <?php if (empty($cartItems)): ?>
    <p style="font-size:1.2rem; color:#f2d164; text-align:center; margin-top:3rem;">Your cart is empty.</p>
  <?php else: ?>
  <table aria-describedby="cart-summary">
    <thead>
      <tr>
        <th scope="col">Product</th>
        <th scope="col">Size</th>
        <th scope="col">Price</th>
        <th scope="col">Quantity</th>
        <th scope="col">Subtotal</th>
        <th scope="col" aria-label="Remove Item"></th>
      </tr>
    </thead>
    <tbody id="cart-body">
      <?php $grandTotal = 0; foreach ($cartItems as $key => $item):
        $stmt = $conn->prepare("SELECT name, image FROM products WHERE id = ?");
        $stmt->bind_param("i", $item['product_id']);
        $stmt->execute();
        $prod = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$prod) { unset($cartItems[$key]); continue; }
        $total = $item['price'] * $item['quantity'];
        $grandTotal += $total;
      ?>
      <tr data-key="<?= htmlspecialchars($key) ?>">
        <td data-label="Product">
          <img src="images/<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" />
          <div style="margin-top:6px; font-weight:600; font-size:1.05rem; color:#d4af37;"><?= htmlspecialchars($prod['name']) ?></div>
        </td>
        <td data-label="Size"><?= htmlspecialchars($item['size']) ?></td>
        <td data-label="Price">$<?= number_format($item['price'], 2) ?></td>
        <td data-label="Quantity">
          <button class="qty-btn" aria-label="Decrease quantity" onclick="updateQty('<?= $key ?>', -1)">−</button>
          <span class="qty-display" id="qty-<?= $key ?>"><?= $item['quantity'] ?></span>
          <button class="qty-btn" aria-label="Increase quantity" onclick="updateQty('<?= $key ?>', 1)">+</button>
        </td>
        <td data-label="Subtotal" id="subtotal-<?= $key ?>">$<?= number_format($total, 2) ?></td>
        <td data-label="Remove">
          <button class="delete-btn" aria-label="Remove <?= htmlspecialchars($prod['name']) ?>" onclick="removeItem('<?= $key ?>')">
            <i class="fa-solid fa-trash"></i>
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
      <tr class="total-row" aria-live="polite" aria-atomic="true">
        <td colspan="4" style="text-align:right;">Total:</td>
        <td colspan="2" id="grand-total">$<?= number_format($grandTotal, 2) ?></td>
      </tr>
    </tbody>
  </table>

  <a href="checkout.php" class="checkout-btn" role="button" aria-label="Proceed to checkout">Proceed to Checkout</a>
  <?php endif; ?>
</div>

<script>
function updateQty(key, delta){
  fetch('php/update_cart.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({key:key, delta:delta})
  })
  .then(res => res.json())
  .then(d => {
    if(d.success){
      if(d.newQty === 0){
        removeRow(key);
      } else {
        document.getElementById('qty-'+key).textContent = d.newQty;
        document.getElementById('subtotal-'+key).textContent = '$'+d.newSubtotal;
      }
      document.getElementById('grand-total').textContent = '$'+d.newTotal;
    }
  })
  .catch(() => alert('Failed to update quantity.'));
}

function removeItem(key){
  fetch('php/update_cart.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({key:key, remove:true})
  })
  .then(res => res.json())
  .then(d => {
    if(d.success){
      removeRow(key);
    } else {
      alert('Failed to remove item.');
    }
  })
  .catch(() => alert('Failed to remove item.'));
}

function removeRow(key){
  const row = document.querySelector(`[data-key="${key}"]`);
  if(row) row.remove();
  // Update total to zero if no items left
  const rows = document.querySelectorAll('tbody tr[data-key]');
  if(rows.length === 0){
    document.getElementById('grand-total').textContent = '$0.00';
    // Optionally show empty cart message
    const container = document.querySelector('.container');
    container.innerHTML = '<h1>Your Cart</h1><p style="font-size:1.2rem; color:#f2d164; text-align:center; margin-top:3rem;">Your cart is empty.</p>';
  }
}
</script>

</body>
</html>
