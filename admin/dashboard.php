<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../php/db.php';

// Sales
$salesResult = $conn->query("SELECT SUM(total) AS total_sales FROM orders");
$totalSales = $salesResult->fetch_assoc()['total_sales'] ?? 0.00;

// Orders
$ordersResult = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$totalOrders = $ordersResult->fetch_assoc()['total_orders'] ?? 0;

// Customers
$customersResult = $conn->query("SELECT COUNT(*) AS total_customers FROM users WHERE role='customer'");
$totalCustomers = $customersResult->fetch_assoc()['total_customers'] ?? 0;

// Monthly Sales
$salesByMonth = [];
$monthLabels = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $monthLabels[] = date('M Y', strtotime($month));
    $query = $conn->prepare("SELECT SUM(total) as monthly_total FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $query->bind_param('s', $month);
    $query->execute();
    $result = $query->get_result();
    $row = $result->fetch_assoc();
    $salesByMonth[] = $row['monthly_total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Velvet Vogue</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #f4f6f8;
        color: #1a2a45;
        display: flex;
    }
    /* Sidebar */
    .sidebar {
        width: 220px;
        background: #1a2a45;
        color: white;
        height: 100vh;
        position: fixed;
        top: 0; left: 0;
        display: flex;
        flex-direction: column;
        padding-top: 1rem;
    }
    .sidebar h2 {
        text-align: center;
        color: #f1c40f;
        margin-bottom: 2rem;
    }
    .sidebar a {
        padding: 0.8rem 1rem;
        text-decoration: none;
        color: white;
        display: block;
        transition: background 0.3s;
    }
    .sidebar a:hover {
        background: #f1c40f;
        color: #1a2a45;
    }
    /* Main content */
    .main {
        margin-left: 220px;
        width: calc(100% - 220px);
    }
    /* Navbar */
    nav {
        background: white;
        padding: 1rem 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    nav h1 {
        font-size: 1.5rem;
        color: #1a2a45;
    }
    nav .user {
        font-weight: bold;
        color: #1a2a45;
    }
    nav .user a {
        color: #f1c40f;
        margin-left: 1rem;
        text-decoration: none;
    }
    /* Stats cards */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(240px,1fr));
        gap: 1.5rem;
        padding: 2rem;
    }
    .stat {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        text-align: center;
    }
    .stat h3 {
        margin-bottom: 0.5rem;
        font-size: 1rem;
        color: #7f8c8d;
    }
    .stat p {
        font-size: 2rem;
        font-weight: bold;
        color: #f1c40f;
    }
    /* Chart section */
    .chart-container {
        padding: 2rem;
    }
    .chart-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>
</head>
<body>

<div class="sidebar">
    <h2>Velvet Vogue</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="add_product.php">Add Product</a>
    <a href="orders.php">Orders</a>
    <a href="upload_slides.php">Manage Slides</a>
    <a href="add_admin.php">Add Admin</a>
</div>

<div class="main">
    <nav>
        <h1>Admin Dashboard</h1>
        <div class="user">
            Admin | <a href="../logout.php">Logout</a>
        </div>
    </nav>

    <div class="stats">
        <div class="stat">
            <h3>Total Sales</h3>
            <p>$<?= number_format($totalSales, 2) ?></p>
        </div>
        <div class="stat">
            <h3>Completed Orders</h3>
            <p><?= $totalOrders ?></p>
        </div>
        <div class="stat">
            <h3>Customers</h3>
            <p><?= $totalCustomers ?></p>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-card">
            <h3>Sales (Last 6 Months)</h3>
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($monthLabels) ?>,
            datasets: [{
                label: 'Sales ($)',
                data: <?= json_encode($salesByMonth) ?>,
                backgroundColor: 'rgba(241,196,15,0.2)',
                borderColor: 'rgba(241,196,15,1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#f1c40f'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: val => '$' + val } }
            }
        }
    });
</script>

</body>
</html>
