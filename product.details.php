<?php
include 'php/db.php';

if (!isset($_GET['id'])) {
  header('Location: index.php');
  exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
  echo "Product not found.";
  exit();
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($product['name']) ?> | Velvet Vogue</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<nav>
  <a href="index.php" class="logo">
    <img src="images/logo.png" alt="Velvet Vogue Logo" />
    Velvet Vogue
  </a>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="men.php">Men</a></li>
    <li><a href="women.php">Women</a></li>
    <li><a href="kids.php">Kids</a></li>
    <li><a href="new-arrivals.php">New Arrivals</a></li>
    <li><a href="contact.html">Contact</a></li>
  </ul>
  <div class="icons">
    <a href="login.html" title="Login"><i class="fa-solid fa-user"></i></a>
    <a href="cart.php" title="Shopping Cart"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</nav>

<main style="padding:2rem 1.5rem; max-width: 900px; margin: 0 auto;">
  <h1><?= htmlspecialchars($product['name']) ?></h1>
  <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%; max-height: 450px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem;">
  <p><strong>Category:</strong> <?= ucfirst(htmlspecialchars($product['category'])) ?></p>
  <p><strong>Size:</strong> <?= htmlspecialchars($product['size']) ?></p>
  <p><strong>Price:</strong> $<?= number_format($product['price'], 2) ?></p>
  <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
  <button style="background:#c62f63; color:#fff; border:none; padding:0.8rem 1.2rem; border-radius: 6px; font-weight:700; cursor:pointer;">Add to Cart</button>
</main>

</body>
</html>
