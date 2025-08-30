<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../php/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$name || !$email || !$password) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $password_confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
            $stmt->bind_param("sss", $name, $email, $hash);
            if ($stmt->execute()) {
                $success = "New admin added successfully!";
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

// Fetch all admins
$adminsResult = $conn->query("SELECT id, name, email FROM users WHERE role='admin' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Add Admin | Velvet Vogue</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f7f9;
    margin: 0; padding: 0;
  }
  nav {
    background: linear-gradient(90deg, #d4af37, #0a2540);
    padding: 1rem 2rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
  }
  nav a {
    color: white;
    text-decoration: none;
    margin-left: 1rem;
    font-weight: 600;
  }
  nav a:hover {
    text-decoration: underline;
  }
  .container {
    max-width: 900px;
    margin: 2rem auto 4rem;
    background: white;
    padding: 2rem 3rem;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgb(13 27 42 / 10%);
  }
  h1 {
    color: #0a2540;
    text-align: center;
    margin-bottom: 1.8rem;
  }
  form label {
    display: block;
    margin-top: 1.2rem;
    font-weight: 700;
    color: #0a2540;
  }
  form input[type="text"],
  form input[type="email"],
  form input[type="password"] {
    width: 100%;
    padding: 0.6rem 0.8rem;
    margin-top: 0.3rem;
    border: 1.8px solid #d4af37;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  form input[type="text"]:focus,
  form input[type="email"]:focus,
  form input[type="password"]:focus {
    border-color: #0a2540;
    outline: none;
  }
  form button {
    margin-top: 2rem;
    background: #d4af37;
    border: none;
    padding: 0.75rem 1.8rem;
    color: #0a2540;
    font-weight: 700;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgb(212 175 55 / 0.5);
    transition: background-color 0.3s ease;
  }
  form button:hover {
    background: #b18d29;
  }
  .message {
    text-align: center;
    font-weight: 700;
    margin-bottom: 1.2rem;
    padding: 0.8rem;
    border-radius: 6px;
  }
  .error {
    background: #f8d7da;
    color: #842029;
  }
  .success {
    background: #d1e7dd;
    color: #0f5132;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 3rem;
    font-size: 1rem;
  }
  th, td {
    padding: 0.9rem 1rem;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }
  th {
    background: linear-gradient(90deg, #d4af37, #0a2540);
    color: white;
  }
  tbody tr:hover {
    background: #f9f7f1;
  }
  caption {
    caption-side: top;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 0.8rem;
    color: #0a2540;
  }
</style>
</head>
<body>

<nav>
  <div>Velvet Vogue Admin</div>
  <div>
    <a href="dashboard.php">Dashboard</a>
    <a href="../logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <h1>Add New Admin</h1>

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($success): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="post" novalidate>
    <label for="name">Full Name *</label>
    <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />

    <label for="password">Password *</label>
    <input type="password" id="password" name="password" required />

    <label for="password_confirm">Confirm Password *</label>
    <input type="password" id="password_confirm" name="password_confirm" required />

    <button type="submit">Add Admin</button>
  </form>

  <table aria-label="List of admins">
    <caption>Current Admins</caption>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($adminsResult->num_rows > 0): ?>
        <?php while ($admin = $adminsResult->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($admin['id']) ?></td>
            <td><?= htmlspecialchars($admin['name']) ?></td>
            <td><?= htmlspecialchars($admin['email']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3" style="text-align:center; color:#888;">No admins found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
