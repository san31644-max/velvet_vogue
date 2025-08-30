<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../php/db.php';

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>View Orders | Admin Dashboard | Velvet Vogue</title>

<style>
  /* Reset & base */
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
    font-weight: 600;
    display: flex;
    justify-content: space-between;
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
    max-width: 1000px;
    margin: 2.5rem auto 5rem;
    background: white;
    padding: 2rem 2.5rem;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
  }
  h1 {
    text-align: center;
    color: #1a2a45;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin-bottom: 1.5rem;
  }

  /* Search input */
  #searchInput {
    width: 100%;
    max-width: 300px;
    padding: 0.6rem 1rem;
    border: 2px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    margin-bottom: 1.5rem;
    transition: border-color 0.3s ease;
  }
  #searchInput:focus {
    border-color: #f1c40f;
    outline: none;
    box-shadow: 0 0 8px rgba(241, 196, 15, 0.7);
  }

  /* Table styles */
  .table-wrapper {
    overflow-x: auto;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
  }
  thead th {
    position: sticky;
    top: 0;
    background-color: #1a2a45;
    color: #f1c40f;
    padding: 1rem 1.2rem;
    text-align: left;
    font-weight: 700;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px rgba(241, 196, 15, 0.5);
    z-index: 10;
  }
  tbody td {
    padding: 0.9rem 1.2rem;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
  }
  tbody tr:hover {
    background-color: #f1c40f22; /* subtle gold highlight */
    cursor: default;
  }
  tbody tr:nth-child(even) {
    background-color: #fafafa;
  }

  /* Responsive */
  @media (max-width: 720px) {
    table {
      min-width: 600px;
    }
  }

  /* No data message */
  .no-data {
    text-align: center;
    padding: 2rem 0;
    font-style: italic;
    color: #888;
    font-weight: 600;
  }
</style>

<script>
  // Simple client-side search filter
  function filterOrders() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('ordersTable');
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) {
      let visible = false;
      const tds = tr[i].getElementsByTagName('td');
      for (let j = 0; j < tds.length; j++) {
        if (tds[j] && tds[j].textContent.toLowerCase().indexOf(filter) > -1) {
          visible = true;
          break;
        }
      }
      tr[i].style.display = visible ? '' : 'none';
    }
  }
</script>

</head>
<body>

<nav>
  <div>Velvet Vogue Admin</div>
  <div>
    <a href="dashboard.php" aria-label="Dashboard">Dashboard</a>
    <a href="products.php" aria-label="Manage Products">Manage Products</a>
    <a href="add_product.php" aria-label="Add Product">Add Product</a>
    <a href="add_admin.php" aria-label="Add Admin">Add Admin</a>
    <a href="../logout.php" aria-label="Logout">Logout</a>
  </div>
</nav>

<div class="container" role="main" aria-labelledby="orders-title">
  <h1 id="orders-title">Orders</h1>

  <input type="search" id="searchInput" onkeyup="filterOrders()" placeholder="Search orders..." aria-label="Search orders" />

  <div class="table-wrapper" role="region" aria-live="polite" aria-relevant="additions removals" aria-describedby="orders-desc">
    <table id="ordersTable" aria-describedby="orders-desc">
      <caption id="orders-desc" class="sr-only">List of recent customer orders</caption>
      <thead>
        <tr>
          <th scope="col">Order ID</th>
          <th scope="col">Customer Name</th>
          <th scope="col">Email</th>
          <th scope="col">Address</th>
          <th scope="col">Payment Method</th>
          <th scope="col">Total</th>
          <th scope="col">Order Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($orders->num_rows > 0): ?>
          <?php while ($order = $orders->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($order['id']) ?></td>
              <td><?= htmlspecialchars($order['customer_name']) ?></td>
              <td><?= htmlspecialchars($order['email']) ?></td>
              <td><?= htmlspecialchars($order['address']) ?></td>
              <td><?= htmlspecialchars($order['payment_method']) ?></td>
              <td>$<?= number_format($order['total'], 2) ?></td>
              <td><?= htmlspecialchars($order['created_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="no-data">No orders found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
