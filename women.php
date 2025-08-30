<?php
session_start();
include 'php/db.php';

// Fetch women products
$womenProducts = $conn->query("SELECT * FROM products WHERE category='women' ORDER BY created_at DESC");

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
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
    header("Location: women.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Velvet Vogue | Women</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background-color: #f5f5f5;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
    nav {
      background: #1e3a8a;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.75rem 1.5rem;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    }
    nav .logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 1.4rem;
      text-decoration: none;
      color: white;
    }
    nav .logo img {
      height: 40px;
      margin-right: 10px;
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
      transition: color 0.3s ease;
    }
    nav ul li a.active,
    nav ul li a:hover {
      color: #fbbf24;
    }
    nav .icons a {
      color: white;
      font-size: 1.3rem;
      margin-left: 1rem;
      transition: color 0.3s;
    }
    nav .icons a:hover {
      color: #fbbf24;
    }

    /* Page Title */
    h2 {
      text-align: center;
      margin: 1.5rem 0;
      color: #1e3a8a;
      font-size: 2rem;
      font-weight: 700;
      border-bottom: 3px solid #fbbf24;
      display: inline-block;
      padding-bottom: 0.25rem;
    }

    /* Product Grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 20px;
      max-width: 1100px;
      margin: 1.5rem auto;
      padding: 0 1rem;
    }
    .product-card {
      border-radius: 10px;
      overflow: hidden;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(30,58,138,0.3);
    }
    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .product-info {
      padding: 0.75rem;
    }
    .product-name {
      font-weight: 700;
      font-size: 1.1rem;
      color: #1e3a8a;
    }
    .product-price {
      color: #fbbf24;
      font-weight: 700;
      font-size: 1.2rem;
      margin-top: 0.5rem;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 100;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }
    .modal-content {
      background: white;
      border-radius: 10px;
      max-width: 500px;
      padding: 1.5rem;
      position: relative;
      animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .modal-close {
      position: absolute;
      top: 12px; right: 12px;
      font-size: 1.8rem;
      cursor: pointer;
      color: #1e3a8a;
      border: none;
      background: none;
    }
    .modal img {
      width: 100%;
      border-radius: 8px;
      object-fit: cover;
      max-height: 250px;
    }
    .sizes {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin: 0.5rem 0;
    }
    .size-btn {
      border: 2px solid #1e3a8a;
      background: white;
      color: #1e3a8a;
      padding: 0.3rem 0.8rem;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s, color 0.3s;
    }
    .size-btn.selected,
    .size-btn:hover {
      background: #1e3a8a;
      color: white;
    }
    .add-cart-btn {
      background: #fbbf24;
      color: #1e3a8a;
      border: none;
      padding: 0.75rem;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
    }
    .add-cart-btn:hover {
      background: #e0a918;
    }
  </style>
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
    <li><a href="women.php" class="active">Women</a></li>
    <li><a href="kids.php">Kids</a></li>
    <li><a href="new-arrivals.php">New Arrivals</a></li>
  </ul>
  <div class="icons">
    <a href="login.php" title="Login"><i class="fa-solid fa-user"></i></a>
    <a href="cart.php" title="Shopping Cart"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</nav>

<div style="text-align:center;">
  <h2>Women's Collection</h2>
</div>

<div class="product-grid">
  <?php while ($product = $womenProducts->fetch_assoc()): ?>
    <div class="product-card" 
         data-id="<?= $product['id'] ?>"
         data-name="<?= htmlspecialchars($product['name']) ?>"
         data-desc="<?= htmlspecialchars($product['description']) ?>"
         data-image="images/<?= htmlspecialchars($product['image']) ?>"
         data-sizes="<?= htmlspecialchars($product['size']) ?>"
         data-size-prices="<?= htmlspecialchars($product['size_prices']) ?>">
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
    <img id="modalImage" src="" alt="" />
    <h3 id="modalTitle" style="color:#1e3a8a;"></h3>
    <p id="modalDescription"></p>

    <form method="POST" id="addToCartForm">
      <input type="hidden" name="product_id" id="productId" />
      <input type="hidden" name="size" id="productSize" />
      <input type="hidden" name="price" id="productPrice" />

      <div>
        <strong>Select Size:</strong>
        <div class="sizes" id="sizeButtons"></div>
      </div>

      <div>
        <strong>Price: </strong><span id="modalPrice" style="color:#fbbf24;"></span>
      </div>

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
        sizePrices: card.dataset['sizePrices'].split(',')
      };
      selectedSizeIndex = null;

      modalImage.src = currentProduct.image;
      modalTitle.textContent = currentProduct.name;
      modalDescription.textContent = currentProduct.description;
      modalPrice.textContent = "$" + parseFloat(currentProduct.sizePrices[0]).toFixed(2);

      sizeButtonsContainer.innerHTML = '';
      currentProduct.sizes.forEach((size, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = size;
        btn.className = 'size-btn';
        btn.dataset.index = idx;
        btn.addEventListener('click', () => {
          sizeButtonsContainer.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');
          selectedSizeIndex = idx;
          modalPrice.textContent = "$" + parseFloat(currentProduct.sizePrices[idx]).toFixed(2);
          addToCartBtn.disabled = false;
          productIdInput.value = currentProduct.id;
          productSizeInput.value = size;
          productPriceInput.value = parseFloat(currentProduct.sizePrices[idx]).toFixed(2);
        });
        sizeButtonsContainer.appendChild(btn);
      });

      addToCartBtn.disabled = true;
      modal.style.display = 'flex';
    });
  });

  modalCloseBtn.addEventListener('click', () => modal.style.display = 'none');
  window.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });
</script>

</body>
</html>
