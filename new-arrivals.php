<?php
session_start();
include 'php/db.php';

// Fetch latest products
$newArrivals = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 12");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['size'], $_POST['price'])) {
    $product_id = (int)$_POST['product_id'];
    $size = $_POST['size'];
    $price = (float)$_POST['price'];
    $cart_key = $product_id . '_' . $size;

    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$cart_key] = [
            'product_id' => $product_id,
            'size' => $size,
            'price' => $price,
            'quantity' => 1
        ];
    }
    header("Location: new-arrivals.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Velvet Vogue | New Arrivals</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #fff;
    }
    .hero-banner {
      height: 60vh;
      background: url('images/new-arrivals-hero.jpg') no-repeat center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
      animation: fadeIn 2s ease-in-out;
    }
    .hero-banner h1 {
      font-size: 3rem;
      background: rgba(0,0,0,0.4);
      padding: 1rem 2rem;
      border-radius: 10px;
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    h2.section-title {
      text-align: center;
      color: #c62f63;
      font-size: 2rem;
      margin: 2rem 0 1rem;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 1.5rem;
      max-width: 1200px;
      margin: 0 auto 2rem;
      padding: 0 1rem;
    }

    .product-card {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      position: relative;
      cursor: pointer;
    }

    .product-card:hover {
      transform: scale(1.05);
    }

    .product-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .product-info {
      padding: 1rem;
      text-align: center;
    }

    .product-name {
      font-weight: bold;
      color: #333;
    }

    .product-price {
      color: #c62f63;
      margin-top: 0.3rem;
      font-weight: bold;
    }

    .ribbon {
      position: absolute;
      top: 12px;
      left: -5px;
      background: #c62f63;
      color: white;
      padding: 4px 10px;
      font-size: 0.8rem;
      transform: rotate(-45deg);
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Modal styling */
    .modal {
      display: none;
      position: fixed;
      z-index: 100;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.7);
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    .modal-content {
      background: white;
      border-radius: 8px;
      max-width: 500px;
      padding: 1.5rem;
      position: relative;
      animation: slideIn 0.4s ease;
    }

    @keyframes slideIn {
      from {transform: translateY(100px); opacity: 0;}
      to {transform: translateY(0); opacity: 1;}
    }

    .modal-close {
      position: absolute;
      top: 10px; right: 15px;
      font-size: 1.5rem;
      color: #c62f63;
      background: none;
      border: none;
      cursor: pointer;
    }

    .sizes {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin: 0.5rem 0;
    }

    .size-btn {
      border: 1.5px solid #c62f63;
      background: white;
      color: #c62f63;
      padding: 0.3rem 0.8rem;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }

    .size-btn.selected,
    .size-btn:hover {
      background: #c62f63;
      color: white;
    }

    .add-cart-btn {
      background: #c62f63;
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      margin-top: 1rem;
    }

    nav {
      position: sticky;
      top: 0;
      background: #c62f63;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.75rem 1.5rem;
      z-index: 10;
    }

    nav .logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 1.4rem;
      text-decoration: none;
      color: white;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
    }

    nav .icons {
      display: flex;
      gap: 1rem;
      font-size: 1.3rem;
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
    <li><a href="new-arrivals.php" class="active">New Arrivals</a></li>
  </ul>
  <div class="icons">
    <a href="login.php"><i class="fa fa-user"></i></a>
    <a href="cart.php"><i class="fa fa-cart-shopping"></i></a>
  </div>
</nav>

<section class="hero-banner">
  <h1>🔥 Just Dropped - Explore the Fresh Styles</h1>
</section>

<h2 class="section-title">New Arrivals</h2>
<div class="product-grid">
  <?php while ($product = $newArrivals->fetch_assoc()): ?>
    <div class="product-card"
         data-id="<?= $product['id'] ?>"
         data-name="<?= htmlspecialchars($product['name']) ?>"
         data-desc="<?= htmlspecialchars($product['description']) ?>"
         data-image="images/<?= htmlspecialchars($product['image']) ?>"
         data-sizes="<?= htmlspecialchars($product['size']) ?>"
         data-size-prices="<?= htmlspecialchars($product['size_prices']) ?>">
      <span class="ribbon">Just Dropped</span>
      <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
      <div class="product-info">
        <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
        <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <button class="modal-close">&times;</button>
    <img id="modalImage" src="" alt="" style="width:100%; max-height:200px; object-fit:cover;" />
    <h3 id="modalTitle"></h3>
    <p id="modalDescription"></p>
    <form method="POST" id="addToCartForm">
      <input type="hidden" name="product_id" id="productId" />
      <input type="hidden" name="size" id="productSize" />
      <input type="hidden" name="price" id="productPrice" />
      <div class="sizes" id="sizeButtons"></div>
      <div><strong>Price: </strong><span id="modalPrice"></span></div>
      <button type="submit" class="add-cart-btn" id="addToCartBtn" disabled>Add to Cart</button>
    </form>
  </div>
</div>

<script>
  const modal = document.getElementById('productModal');
  const modalImage = document.getElementById('modalImage');
  const modalTitle = document.getElementById('modalTitle');
  const modalDescription = document.getElementById('modalDescription');
  const sizeButtonsContainer = document.getElementById('sizeButtons');
  const modalPrice = document.getElementById('modalPrice');
  const addToCartBtn = document.getElementById('addToCartBtn');
  const modalCloseBtn = document.querySelector('.modal-close');
  const productIdInput = document.getElementById('productId');
  const productSizeInput = document.getElementById('productSize');
  const productPriceInput = document.getElementById('productPrice');

  let selectedSizeIndex = null;
  let currentProduct = null;

  document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', () => {
      currentProduct = {
        id: card.dataset.id,
        name: card.dataset.name,
        description: card.dataset.desc,
        image: card.dataset.image,
        sizes: card.dataset.sizes.split(','),
        sizePrices: card.dataset.sizePrices.split(',')
      };
      selectedSizeIndex = null;
      modalImage.src = currentProduct.image;
      modalTitle.textContent = currentProduct.name;
      modalDescription.textContent = currentProduct.description;
      sizeButtonsContainer.innerHTML = '';
      currentProduct.sizes.forEach((size, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'size-btn';
        btn.textContent = size;
        btn.addEventListener('click', () => {
          document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');
          selectedSizeIndex = idx;
          modalPrice.textContent = '$' + parseFloat(currentProduct.sizePrices[idx]).toFixed(2);
          productIdInput.value = currentProduct.id;
          productSizeInput.value = size;
          productPriceInput.value = parseFloat(currentProduct.sizePrices[idx]).toFixed(2);
          addToCartBtn.disabled = false;
        });
        sizeButtonsContainer.appendChild(btn);
      });
      modal.style.display = 'flex';
    });
  });

  modalCloseBtn.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  window.addEventListener('click', e => {
    if (e.target === modal) modal.style.display = 'none';
  });
</script>

</body>
</html>
