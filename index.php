<?php
include 'php/db.php';

// Fetch new arrivals (latest 6 products)
$newArrivals = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");

// Fetch Men products (limit 4 for homepage)
$menProducts = $conn->query("SELECT * FROM products WHERE category='men' LIMIT 4");

// Fetch Women products (limit 4)
$womenProducts = $conn->query("SELECT * FROM products WHERE category='women' LIMIT 4");

// Fetch Kids products (limit 4)
$kidsProducts = $conn->query("SELECT * FROM products WHERE category='kids' LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Velvet Vogue | Home</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    /* Blue & Gold Theme Overrides */

    body {
      background-color: #f0f3f7;
      color: #1a2a45;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0; padding: 0;
    }

    nav {
      background-color: #1a2a45;
      color: #f1c40f;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 2rem;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(241, 196, 15, 0.2);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    nav a.logo {
      color: #f1c40f;
      font-size: 1.75rem;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      font-weight: 900;
      text-shadow: 1px 1px 3px rgba(241, 196, 15, 0.6);
    }

    nav a.logo img {
      height: 40px;
      filter: drop-shadow(0 0 2px #f1c40f);
    }

    nav ul#nav-menu {
      list-style: none;
      display: flex;
      gap: 2rem;
      margin: 0;
      padding: 0;
    }

    nav ul#nav-menu li a {
      color: #f1c40f;
      font-weight: 700;
      font-size: 1.1rem;
      text-decoration: none;
      padding: 0.25rem 0.5rem;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }

    nav ul#nav-menu li a:hover,
    nav ul#nav-menu li a:focus {
      background-color: #f1c40f;
      color: #1a2a45;
      outline: none;
      box-shadow: 0 0 8px #f1c40f;
    }

    .icons a {
      color: #f1c40f;
      font-size: 1.3rem;
      margin-left: 1.5rem;
      transition: color 0.3s ease;
    }

    .icons a:hover,
    .icons a:focus {
      color: #ffd95a;
      outline: none;
      text-shadow: 0 0 10px #ffd95a;
    }

    .hamburger {
      display: none;
      font-size: 1.7rem;
      cursor: pointer;
      color: #f1c40f;
    }

    /* Responsive Nav */
    @media (max-width: 768px) {
      nav ul#nav-menu {
        display: none;
        flex-direction: column;
        background-color: #1a2a45;
        position: absolute;
        top: 64px;
        right: 0;
        width: 200px;
        padding: 1rem;
        border-radius: 0 0 0 8px;
        box-shadow: 0 8px 20px rgba(241, 196, 15, 0.3);
      }
      nav ul#nav-menu.active {
        display: flex;
      }
      .hamburger {
        display: block;
      }
    }

    /* Hero Section */
    .hero {
      position: relative;
      height: 60vh;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #f1c40f;
      font-size: 2.5rem;
      font-weight: 800;
      text-align: center;
      text-shadow:
        2px 2px 8px rgba(0,0,0,0.5),
        0 0 10px #f1c40f;
      letter-spacing: 2px;
    }

    .hero video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      transform: translate(-50%, -50%);
      object-fit: cover;
      filter: brightness(0.5);
      z-index: 0;
    }

    .hero .content {
      position: relative;
      z-index: 2;
      max-width: 900px;
      padding: 1rem 2rem;
    }

    /* Features */
    .features {
      display: flex;
      justify-content: center;
      gap: 2rem;
      padding: 1.5rem 0;
      background-color: #142139;
      color: #f1c40f;
      font-weight: 700;
      font-size: 1.1rem;
      text-align: center;
      box-shadow: inset 0 -2px 5px #f1c40f;
    }

    .feature-item {
      flex: 1 1 140px;
      padding: 0.5rem;
      border-right: 1px solid #f1c40f;
    }

    .feature-item:last-child {
      border-right: none;
    }

    /* Product Sections */
    section {
      max-width: 1200px;
      margin: 3rem auto;
      padding: 0 2rem;
    }

    section h2 {
      color: #1a2a45;
      font-weight: 800;
      font-size: 2.25rem;
      margin-bottom: 1.5rem;
      text-align: center;
      letter-spacing: 1.2px;
      text-shadow: 0 0 3px #f1c40f;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px,1fr));
      gap: 1.8rem;
    }

    .product-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(241, 196, 15, 0.15);
      overflow: hidden;
      text-decoration: none;
      color: #1a2a45;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .product-card:hover,
    .product-card:focus {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(241, 196, 15, 0.35);
      outline: none;
    }

    .product-card img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      border-bottom: 4px solid #f1c40f;
      filter: drop-shadow(0 0 4px #f1c40f);
    }

    .product-info {
      padding: 1rem 1rem 1.2rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-name {
      font-weight: 700;
      font-size: 1.15rem;
      margin-bottom: 0.4rem;
      text-shadow: 0 0 2px #f1c40f;
    }

    .product-price {
      font-weight: 900;
      font-size: 1.25rem;
      color: #f1c40f;
      letter-spacing: 0.03em;
      text-shadow: 0 0 3px #d4af37;
    }

    /* Footer */
    footer {
      background: linear-gradient(145deg, #1a2a45, #142139);
      box-shadow:
        inset 0 5px 10px rgba(241, 196, 15, 0.5),
        0 8px 15px rgba(0, 0, 0, 0.3);
      color: #f1c40f;
      font-weight: 700;
      font-size: 1rem;
      text-align: center;
      padding: 1.5rem 0;
      letter-spacing: 1px;
      user-select: none;
      position: relative;
      z-index: 10;
      border-radius: 12px 12px 0 0;
      transform-style: preserve-3d;
      perspective: 1000px;
      margin-top: 3rem;
    }

    .footer-content {
      position: relative;
      z-index: 20;
      text-shadow:
        1px 1px 2px rgba(26, 42, 69, 0.8),
        0 0 5px rgba(241, 196, 15, 0.7);
    }
  </style>
</head>
<body>

  <nav>
    <a href="index.php" class="logo" aria-label="Velvet Vogue Home">
      <img src="images/ChatGPT Image Aug 13, 2025, 12_41_21 AM.png" alt="Velvet Vogue Logo" />
      Velvet Vogue
    </a>
    <div class="hamburger" id="hamburger" aria-label="Toggle menu" role="button" tabindex="0">
      <i class="fa fa-bars" aria-hidden="true"></i>
    </div>
    <ul id="nav-menu" role="menu">
      <li><a href="index.php" role="menuitem" tabindex="0">Home</a></li>
      <li><a href="men.php" role="menuitem" tabindex="0">Men</a></li>
      <li><a href="women.php" role="menuitem" tabindex="0">Women</a></li>
      <li><a href="kids.php" role="menuitem" tabindex="0">Kids</a></li>
      <li><a href="new-arrivals.php" role="menuitem" tabindex="0">New Arrivals</a></li>
      <li><a href="contact.html" role="menuitem" tabindex="0">Contact</a></li>
    </ul>
    <div class="icons" role="presentation">
      <a href="login.php" title="Login" aria-label="Login"><i class="fa-solid fa-user"></i></a>
      <a href="cart.php" title="Shopping Cart" aria-label="Shopping Cart"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
  </nav>

  <section class="hero" role="banner" aria-label="Hero Section">
    <video autoplay muted loop playsinline>
      <source src="video/velvet-fashion.mp4" type="video/mp4" />
      Your browser does not support the video tag.
    </video>
    <div class="content">
      Discover Your Style with Velvet Vogue<br />
      Trendy & Elegant Clothing for Every Occasion
    </div>
  </section>

  <section class="features" aria-label="Features">
    <div class="feature-item">Free Shipping</div>
    <div class="feature-item">Quality Fabrics</div>
    <div class="feature-item">24/7 Customer Support</div>
    <div class="feature-item">Easy Returns</div>
    <div class="feature-item">Secure Payments</div>
  </section>

  <section aria-label="New Arrivals">
    <h2>New Arrivals</h2>
    <div class="product-grid">
      <?php while ($product = $newArrivals->fetch_assoc()): ?>
        <a href="product_details.php?id=<?= $product['id'] ?>" class="product-card" tabindex="0" aria-label="View details for <?= htmlspecialchars($product['name']) ?>">
          <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
          <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </section>

  <section aria-label="Kids products">
    <h2>Kids</h2>
    <div class="product-grid">
      <?php while ($product = $kidsProducts->fetch_assoc()): ?>
        <a href="product_details.php?id=<?= $product['id'] ?>" class="product-card" tabindex="0" aria-label="View details for <?= htmlspecialchars($product['name']) ?>">
          <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
          <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </section>

  <section aria-label="Women products">
    <h2>Women</h2>
    <div class="product-grid">
      <?php while ($product = $womenProducts->fetch_assoc()): ?>
        <a href="product_details.php?id=<?= $product['id'] ?>" class="product-card" tabindex="0" aria-label="View details for <?= htmlspecialchars($product['name']) ?>">
          <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
          <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </section>

  <section aria-label="Men products">
    <h2>Men</h2>
    <div class="product-grid">
      <?php while ($product = $menProducts->fetch_assoc()): ?>
        <a href="product_details.php?id=<?= $product['id'] ?>" class="product-card" tabindex="0" aria-label="View details for <?= htmlspecialchars($product['name']) ?>">
          <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
          <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </section>
<footer>
  <div class="footer-container">
    <div class="footer-section about">
      <h3>Velvet Vogue</h3>
      <p>
        Elegant fashion designed to inspire your style.<br />
        Quality fabrics & timely delivery.<br />
        Exceptional support to make your experience seamless.
      </p>
      <p><strong>Address:</strong> 123 Fashion Ave, Style City</p>
      <p><strong>Email:</strong> support@velvetvogue.com</p>
      <p><strong>Phone:</strong> +1 234 567 890</p>
    </div>

    <div class="footer-section links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="men.php">Men</a></li>
        <li><a href="women.php">Women</a></li>
        <li><a href="kids.php">Kids</a></li>
        <li><a href="new-arrivals.php">New Arrivals</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>

    <div class="footer-section social">
      <h3>Follow Us</h3>
      <div class="social-icons">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    &copy; <?= date("Y") ?> Velvet Vogue. All rights reserved.
  </div>
</footer>

<style>
footer {
  background: linear-gradient(135deg, #1b2a4a 0%, #344f7a 100%);
  color: #f2d398; /* Softer gold */
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 3rem 2rem 2rem;
  border-radius: 12px 12px 0 0;
  box-shadow:
    inset 0 3px 12px rgba(242, 211, 152, 0.3),
    0 6px 15px rgba(0, 0, 0, 0.2);
  user-select: none;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  max-width: 1200px;
  margin: 0 auto 1.5rem;
  gap: 2.5rem;
}

.footer-section {
  flex: 1 1 280px;
  min-width: 250px;
}

.footer-section h3 {
  font-weight: 700;
  font-size: 1.8rem;
  margin-bottom: 1rem;
  color: #f2d398;
  letter-spacing: 1.3px;
  text-shadow: 0 0 6px rgba(242, 211, 152, 0.8);
}

.footer-section p,
.footer-section ul {
  font-weight: 600;
  font-size: 1.05rem;
  line-height: 1.7;
  margin: 0 0 0.8rem 0;
  color: #f2d398cc;
}

.footer-section p strong {
  color: #f9e2a1;
}

.footer-section ul {
  list-style: none;
  padding: 0;
}

.footer-section ul li {
  margin-bottom: 0.7rem;
}

.footer-section ul li a {
  color: #f2d398cc;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-section ul li a:hover,
.footer-section ul li a:focus {
  color: #f9e2a1;
  text-decoration: underline;
  outline: none;
}

.social-icons a {
  font-size: 1.7rem;
  color: #f2d398cc;
  margin-right: 1.5rem;
  display: inline-block;
  transition: color 0.3s ease, transform 0.3s ease;
}

.social-icons a:hover,
.social-icons a:focus {
  color: #f9e2a1;
  transform: scale(1.25);
  outline: none;
}

.footer-bottom {
  text-align: center;
  font-weight: 600;
  font-size: 1rem;
  color: #f2d39899;
  border-top: 1px solid #f9e2a133;
  padding-top: 1rem;
  user-select: none;
  letter-spacing: 1.1px;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    align-items: center;
  }
  .footer-section {
    max-width: 90%;
    text-align: center;
  }
  .social-icons a {
    margin-right: 1rem;
  }
}
</style>


</body>
</html>
