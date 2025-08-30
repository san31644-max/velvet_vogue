<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../php/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $size = $_POST['size'] ?? '';
    $size_prices = $_POST['size_prices'] ?? '';

    // Image upload handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $targetDir = '../images/';
        $targetFile = $targetDir . $imageName;

        // Move uploaded image
        if (move_uploaded_file($imageTmp, $targetFile)) {
            // Insert product into DB
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category, size, size_prices, created_at, sales) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 0)");
            $stmt->bind_param("ssdssss", $name, $description, $price, $imageName, $category, $size, $size_prices);
            if ($stmt->execute()) {
                $message = "Product added successfully!";
            } else {
                $message = "Error: " . $stmt->error;
            }
        } else {
            $message = "Failed to upload image.";
        }
    } else {
        $message = "Please upload an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Add Product | Admin Dashboard | Velvet Vogue</title>

<style>
  body {
    background: #f4f6f8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
    color: #2c3e50;
  }
  nav {
    background: #1a2a45;
    padding: 1rem 2rem;
    color: #f1c40f;
    display: flex;
    justify-content: space-between;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(26, 42, 69, 0.5);
  }
  nav a {
    color: #f1c40f;
    text-decoration: none;
    margin-left: 1rem;
  }
  nav a:hover,
  nav a:focus {
    text-decoration: underline;
    outline: none;
  }

  .container {
    max-width: 700px;
    margin: 3rem auto 5rem;
    background: white;
    padding: 2.5rem 3rem;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
  }
  h2 {
    text-align: center;
    color: #1a2a45;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 2rem;
  }

  form label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 700;
    color: #34495e;
  }
  form input[type="text"],
  form input[type="number"],
  form textarea,
  form select,
  form input[type="file"] {
    width: 100%;
    padding: 0.7rem 1rem;
    margin-bottom: 1.3rem;
    border: 2px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    color: #2c3e50;
  }
  form input[type="text"]:focus,
  form input[type="number"]:focus,
  form textarea:focus,
  form select:focus,
  form input[type="file"]:focus {
    border-color: #f1c40f;
    box-shadow: 0 0 8px rgba(241, 196, 15, 0.7);
    outline: none;
  }
  form textarea {
    resize: vertical;
    min-height: 100px;
  }

  button {
    background: #f1c40f;
    border: none;
    padding: 0.85rem 2rem;
    border-radius: 10px;
    font-weight: 800;
    font-size: 1.1rem;
    color: #1a2a45;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(241, 196, 15, 0.5);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    display: block;
    margin: 1.5rem auto 0;
  }
  button:hover,
  button:focus {
    background: #d4ac0d;
    box-shadow: 0 6px 20px rgba(212, 172, 13, 0.8);
    outline: none;
  }

  .message {
    max-width: 700px;
    margin: 1rem auto;
    padding: 1rem 1.5rem;
    background-color: #f9f5d7;
    border-left: 6px solid #f1c40f;
    color: #7a6b00;
    font-weight: 700;
    border-radius: 6px;
    text-align: center;
  }

  @media (max-width: 768px) {
    .container {
      margin: 2rem 1rem 4rem;
      padding: 2rem 1.5rem;
    }
    button {
      width: 100%;
      padding: 1rem;
      font-size: 1.2rem;
    }
  }
</style>

</head>
<body>

<nav>
  <div>Velvet Vogue Admin</div>
  <div>
    <a href="dashboard.php" aria-label="Go to dashboard">Dashboard</a>
    <a href="products.php" aria-label="Manage products">Manage Products</a>
    <a href="add_admin.php" aria-label="Add admin">Add Admin</a>
    <a href="orders.php" aria-label="View orders">View Orders</a>
    <a href="../logout.php" aria-label="Logout">Logout</a>
  </div>
</nav>

<?php if ($message): ?>
  <div class="message" role="alert"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="container" role="main" aria-labelledby="add-product-title">
  <h2 id="add-product-title">Add New Product</h2>

  <form method="POST" enctype="multipart/form-data" novalidate>
    <label for="name">Product Name *</label>
    <input type="text" id="name" name="name" required autocomplete="off" />

    <label for="description">Description *</label>
    <textarea id="description" name="description" required></textarea>

    <label for="price">Base Price (for smallest size) *</label>
    <input type="number" id="price" name="price" step="0.01" min="0" required />

    <label for="image">Product Image *</label>
    <input type="file" id="image" name="image" accept="image/*" required />

    <label for="category">Category *</label>
    <select id="category" name="category" required>
      <option value="">Select category</option>
      <option value="men">Men</option>
      <option value="women">Women</option>
      <option value="kids">Kids</option>
      <option value="new-arrivals">New Arrivals</option>
    </select>

    <label for="size">Sizes (comma separated, e.g. S,M,L,XL) *</label>
    <input type="text" id="size" name="size" placeholder="S,M,L,XL" required />

    <label for="size_prices">Size Prices (comma separated, matching sizes, e.g. 15.99,17.99,19.99,21.99) *</label>
    <input type="text" id="size_prices" name="size_prices" placeholder="15.99,17.99,19.99,21.99" required />

    <button type="submit">Add Product</button>
  </form>
</div>

</body>
</html>
