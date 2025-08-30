<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../php/db.php';

// Handle delete product request
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    // Delete product image file first 
    $res = $conn->query("SELECT image FROM products WHERE id=$del_id");
    if ($res && $row = $res->fetch_assoc()) {
        $image_path = "../images/" . $row['image'];
        if (file_exists($image_path)) unlink($image_path);
    }
    $conn->query("DELETE FROM products WHERE id=$del_id");
    header("Location: products.php");
    exit();
}

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Products | Admin | Velvet Vogue</title>

<style>
  /* Reset and base */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
    margin: 0; padding: 0;
    color: #2c3e50;
  }
  nav {
    background: #1a2a45;
    padding: 1rem 2rem;
    color: #f1c40f;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(26, 42, 69, 0.5);
  }
  nav a {
    color: #f1c40f;
    text-decoration: none;
    font-weight: 600;
    margin-left: 1rem;
  }
  nav a:hover {
    text-decoration: underline;
  }
  .container {
    max-width: 1200px;
    margin: 2rem auto 4rem auto;
    padding: 2rem 2rem 3rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
  }
  h1 {
    color: #34495e;
    text-align: center;
    margin-bottom: 2rem;
    font-weight: 700;
    letter-spacing: 1.5px;
  }

  .add-product-btn {
    background: #f1c40f;
    color: #1a2a45;
    padding: 0.7rem 1.5rem;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 1.5rem;
    box-shadow: 0 3px 10px rgba(241, 196, 15, 0.5);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }
  .add-product-btn:hover,
  .add-product-btn:focus {
    background: #d4ac0d;
    box-shadow: 0 6px 15px rgba(212, 172, 13, 0.7);
    outline: none;
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
    font-size: 0.95rem;
    color: #34495e;
  }
  thead tr th {
    background-color: #1a2a45;
    color: #f1c40f;
    padding: 1rem 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-weight: 700;
    border: none;
    border-radius: 8px 8px 0 0;
  }
  tbody tr {
    background: #f9f9f9;
    box-shadow: 0 3px 8px rgba(26, 42, 69, 0.1);
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }
  tbody tr:hover {
    background: #eaeaea;
  }
  tbody tr td {
    padding: 0.9rem 0.75rem;
    vertical-align: middle;
    border: none;
  }

  img.product-img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(241,196,15,0.3);
    transition: transform 0.3s ease;
  }
  img.product-img:hover {
    transform: scale(1.1);
  }

  a.edit-btn,
  a.delete-btn {
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    padding: 0.3rem 0.6rem;
    border-radius: 6px;
    transition: background-color 0.3s ease, color 0.3s ease;
    font-size: 0.9rem;
  }
  a.edit-btn {
    color: #1a2a45;
    background: #f1c40f;
    box-shadow: 0 3px 8px rgba(241, 196, 15, 0.4);
  }
  a.edit-btn:hover,
  a.edit-btn:focus {
    background: #d4ac0d;
    color: #fff;
    outline: none;
  }
  a.delete-btn {
    color: #fff;
    background: #c0392b;
    box-shadow: 0 3px 8px rgba(192, 57, 43, 0.4);
  }
  a.delete-btn:hover,
  a.delete-btn:focus {
    background: #e74c3c;
    outline: none;
  }

  /* Responsive */
  @media (max-width: 900px) {
    table, thead, tbody, th, td, tr {
      display: block;
    }
    thead tr {
      position: absolute;
      top: -9999px;
      left: -9999px;
    }
    tbody tr {
      margin-bottom: 1.5rem;
      box-shadow: 0 3px 12px rgba(26, 42, 69, 0.15);
      border-radius: 12px;
      padding: 1rem;
    }
    tbody tr td {
      border: none;
      padding-left: 50%;
      text-align: left;
      position: relative;
    }
    tbody tr td:before {
      content: attr(data-label);
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      font-weight: 700;
      color: #1a2a45;
      white-space: nowrap;
    }
    img.product-img {
      width: 50px;
      height: 50px;
    }
  }
</style>

</head>
<body>

<nav>
  <div>Velvet Vogue Admin</div>
  <div>
    <a href="dashboard.php" aria-label="Go to dashboard">Dashboard</a>
    <a href="../logout.php" style="color:#f1c40f;" aria-label="Logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h1>Manage Products</h1>
  <a href="add_product.php" class="add-product-btn" aria-label="Add new product">+ Add New Product</a>

  <?php if ($result->num_rows > 0): ?>
  <table aria-label="Products list" role="table">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Image</th>
        <th scope="col">Name</th>
        <th scope="col">Category</th>
        <th scope="col">Sizes</th>
        <th scope="col">Price</th>
        <th scope="col">Created At</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td data-label="ID"><?= $row['id'] ?></td>
        <td data-label="Image">
          <img src="../images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="product-img" />
        </td>
        <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
        <td data-label="Category"><?= htmlspecialchars($row['category']) ?></td>
        <td data-label="Sizes"><?= htmlspecialchars($row['size']) ?></td>
        <td data-label="Price">$<?= number_format($row['price'], 2) ?></td>
        <td data-label="Created At"><?= $row['created_at'] ?></td>
        <td data-label="Actions">
          <a href="edit_product.php?id=<?= $row['id'] ?>" class="edit-btn" aria-label="Edit product <?= htmlspecialchars($row['name']) ?>">Edit</a> | 
          <a href="products.php?delete_id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this product?')" aria-label="Delete product <?= htmlspecialchars($row['name']) ?>">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p>No products found.</p>
  <?php endif; ?>
</div>

</body>
</html>
