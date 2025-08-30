<?php
session_start();
include 'php/db.php';

$menProducts = $conn->query("SELECT * FROM products WHERE category='men' ORDER BY created_at DESC");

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
    header("Location: men.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Velvet Vogue | Men</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafb;
      margin: 0;
      color: #333;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    a {
      text-decoration: none;
      color: inherit;
    }
    button {
      font-family: inherit;
    }

    /* Navbar */
    nav {
      position: sticky;
      top: 0;
      background: #2c3e50;
      color: #ecf0f1;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 8px rgb(44 62 80 / 0.3);
      z-index: 100;
    }
    nav .logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 2px;
      color: #ecf0f1;
      user-select: none;
    }
    nav .logo img {
      height: 42px;
      margin-right: 12px;
      filter: brightness(0) invert(1);
    }
    nav ul {
      display: flex;
      gap: 2rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    nav ul li a {
      font-weight: 600;
      padding: 0.5rem 0;
      border-bottom: 3px solid transparent;
      transition: border-color 0.3s ease, color 0.3s ease;
    }
    nav ul li a:hover,
    nav ul li a.active {
      color: #e74c3c;
      border-bottom-color: #e74c3c;
    }
    nav .icons a {
      color: #ecf0f1;
      font-size: 1.4rem;
      margin-left: 1.5rem;
      transition: color 0.3s ease;
    }
    nav .icons a:hover {
      color: #e74c3c;
    }

    /* Page title */
    h1.page-title {
      text-align: center;
      margin: 2.5rem auto 1.5rem;
      font-weight: 700;
      font-size: 2.5rem;
      color: #2c3e50;
      letter-spacing: 1.5px;
    }

    /* Product Grid */
    .product-grid {
      max-width: 1200px;
      margin: 0 auto 4rem;
      padding: 0 1rem;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 2rem;
    }

    /* Product Card */
    .product-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgb(0 0 0 / 0.08);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      cursor: pointer;
      transition: box-shadow 0.3s ease, transform 0.3s ease;
      outline-offset: 4px;
      outline: none;
    }
    .product-card:hover,
    .product-card:focus-visible {
      box-shadow: 0 12px 30px rgb(231 76 60 / 0.4);
      transform: translateY(-5px);
      outline: none;
    }

    .product-card img {
      width: 100%;
      height: 260px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .product-card:hover img {
      transform: scale(1.05);
    }

    .product-info {
      padding: 1rem 1.2rem 1.5rem;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .product-name {
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 0.3rem;
      color: #2c3e50;
    }
    .product-price {
      font-weight: 600;
      color: #e74c3c;
      font-size: 1.15rem;
      margin-top: auto;
    }

    /* Modal Background */
    .modal {
      display: none;
      position: fixed;
      z-index: 200;
      inset: 0;
      background-color: rgba(44, 62, 80, 0.85);
      backdrop-filter: blur(6px);
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }
    .modal[aria-hidden="false"] {
      display: flex;
    }

    /* Modal Content */
    .modal-content {
      background: #fff;
      border-radius: 12px;
      max-width: 540px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      padding: 2rem 2.5rem;
      position: relative;
      box-shadow: 0 20px 40px rgb(0 0 0 / 0.2);
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: transparent;
      border: none;
      font-size: 2rem;
      color: #e74c3c;
      cursor: pointer;
      transition: color 0.3s ease;
    }
    .modal-close:hover,
    .modal-close:focus {
      color: #c0392b;
      outline: none;
    }

    .modal-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgb(0 0 0 / 0.1);
    }

    .modal-title {
      font-size: 1.9rem;
      font-weight: 700;
      color: #2c3e50;
      margin: 0;
    }

    .modal-description {
      font-size: 1rem;
      color: #555;
      line-height: 1.5;
      margin-top: 0.3rem;
      margin-bottom: 1rem;
    }

    /* Size Selector */
    .sizes {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
      margin-bottom: 1.25rem;
    }
    .size-btn {
      flex-grow: 1;
      min-width: 50px;
      text-align: center;
      border: 2px solid #e74c3c;
      border-radius: 6px;
      padding: 0.5rem 0;
      font-weight: 600;
      color: #e74c3c;
      background: #fff;
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }
    .size-btn:hover {
      background: #e74c3c;
      color: #fff;
    }
    .size-btn.selected {
      background: #e74c3c;
      color: #fff;
      box-shadow: 0 0 8px #e74c3caa;
    }

    /* Price display */
    .price-display {
      font-weight: 700;
      font-size: 1.3rem;
      color: #e74c3c;
      margin-bottom: 1.5rem;
    }

    /* Add to cart button */
    .add-cart-btn {
      background: #e74c3c;
      border: none;
      color: white;
      font-size: 1.15rem;
      font-weight: 700;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100%;
      user-select: none;
    }
    .add-cart-btn:hover:not(:disabled) {
      background: #c0392b;
    }
    .add-cart-btn:disabled {
      background: #f5b7b1;
      cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .modal-content {
        padding: 1.5rem 1.75rem;
      }
      .modal-image {
        height: 220px;
      }
      .product-card img {
        height: 200px;
      }
    }
  </style>
</head>
<body>

<nav>
  <a href="index.php" class="logo" aria-label="Velvet Vogue Home">
    <img src="images/logo.png" alt="Velvet Vogue Logo" />
    Velvet Vogue
  </a>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="men.php" class="active" aria-current="page">Men</a></li>
    <li><a href="women.php">Women</a></li>
    <li><a href="kids.php">Kids</a></li>
    <li><a href="new-arrivals.php">New Arrivals</a></li>
  </ul>
  <div class="icons" aria-label="User and cart actions">
    <a href="login.php" title="Login"><i class="fa-solid fa-user"></i></a>
    <a href="cart.php" title="Shopping Cart"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</nav>

<h1 class="page-title">Men's Collection</h1>

<div class="product-grid" role="list">
  <?php while ($product = $menProducts->fetch_assoc()): ?>
    <div class="product-card" 
         tabindex="0"
         role="listitem"
         aria-label="View details for <?= htmlspecialchars($product['name']) ?>"
         data-id="<?= (int)$product['id'] ?>"
         data-name="<?= htmlspecialchars($product['name']) ?>"
         data-desc="<?= htmlspecialchars($product['description']) ?>"
         data-image="images/<?= htmlspecialchars($product['image']) ?>"
         data-sizes="<?= htmlspecialchars($product['size']) ?>"
         data-size-prices="<?= htmlspecialchars($product['size_prices']) ?>">
      <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
      <div class="product-info">
        <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
        <div class="product-price">$<?= number_format((float)$product['price'], 2) ?></div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="productModal" class="modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal-content">
    <button class="modal-close" aria-label="Close modal">&times;</button>
    <img id="modalImage" class="modal-image" src="" alt="" />
    <h3 id="modalTitle" class="modal-title"></h3>
    <p id="modalDescription" class="modal-description"></p>

    <form method="POST" id="addToCartForm" novalidate>
      <input type="hidden" name="product_id" id="productId" value="" />
      <input type="hidden" name="size" id="productSize" value="" />
      <input type="hidden" name="price" id="productPrice" value="" />

      <div>
        <strong>Select Size:</strong>
        <div class="sizes" id="sizeButtons" role="list"></div>
      </div>

      <div class="price-display">
        Price: <span id="modalPrice">$0.00</span>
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
  let lastFocusedCard = null;

  function openModal() {
    lastFocusedCard = this;

    currentProduct = {
      id: this.dataset.id,
      name: this.dataset.name,
      description: this.dataset.desc,
      image: this.dataset.image,
      sizes: this.dataset.sizes.split(','),
      sizePrices: this.dataset['sizePrices'].split(',')
    };
    selectedSizeIndex = null;

    modalImage.src = currentProduct.image;
    modalImage.alt = currentProduct.name;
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
      btn.setAttribute('role', 'listitem');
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
    productIdInput.value = '';
    productSizeInput.value = '';
    productPriceInput.value = '';

    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');

    trapFocus(modal);
    modalCloseBtn.focus();
  }

  function closeModal() {
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    releaseFocusTrap();

    if (lastFocusedCard) {
      lastFocusedCard.focus();
    }
  }

  // Attach event listeners
  document.querySelectorAll('.product-card').forEach(card => {
    card.tabIndex = 0;
    card.addEventListener('click', openModal);
    card.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openModal.call(card, e);
      }
    });
  });

  modalCloseBtn.addEventListener('click', closeModal);

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });

  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') {
      closeModal();
    }
  });

  // Focus trap helpers
  let focusableElements = [];
  let firstFocusableElement = null;
  let lastFocusableElement = null;

  function trapFocus(element) {
    focusableElements = element.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    firstFocusableElement = focusableElements[0];
    lastFocusableElement = focusableElements[focusableElements.length -1];

    element.addEventListener('keydown', handleTrap);

    function handleTrap(e) {
      if (e.key === 'Tab') {
        if (e.shiftKey) {
          if (document.activeElement === firstFocusableElement) {
            e.preventDefault();
            lastFocusableElement.focus();
          }
        } else {
          if (document.activeElement === lastFocusableElement) {
            e.preventDefault();
            firstFocusableElement.focus();
          }
        }
      }
    }
  }

  function releaseFocusTrap() {
    modal.removeEventListener('keydown', handleTrap);
  }
</script>

</body>
</html>
