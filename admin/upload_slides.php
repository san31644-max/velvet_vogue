<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../php/db.php';

$message = '';
$validSlideTypes = ['login', 'registration'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['slide_image'])) {
    $slideType = $_POST['slide_type'] ?? 'login';
    if (!in_array($slideType, $validSlideTypes)) $slideType = 'login';

    $file = $_FILES['slide_image'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if ($file['error'] === 0 && in_array($file['type'], $allowedTypes)) {
        $uploadDir = '../login_slides/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid('slide_', true) . '.' . $ext;
        $targetFile = $uploadDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO login_slides (filename, slide_type) VALUES (?, ?)");
            $stmt->bind_param('ss', $newName, $slideType);
            if ($stmt->execute()) {
                $message = "Image uploaded successfully!";
            } else {
                $message = "DB error: Could not save image info.";
                unlink($targetFile);
            }
            $stmt->close();
        } else {
            $message = "Failed to move uploaded file.";
        }
    } else {
        $message = "Invalid file type. Allowed: JPG, PNG, WEBP.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = intval($_POST['delete_id']);
    $stmt = $conn->prepare("SELECT filename FROM login_slides WHERE id = ?");
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $filePath = '../login_slides/' . $row['filename'];
        if (file_exists($filePath)) unlink($filePath);

        $stmtDel = $conn->prepare("DELETE FROM login_slides WHERE id = ?");
        $stmtDel->bind_param('i', $deleteId);
        $stmtDel->execute();
        $stmtDel->close();

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Image not found']);
    }
    $stmt->close();
    exit;
}

$slides = [];
foreach ($validSlideTypes as $type) {
    $stmt = $conn->prepare("SELECT * FROM login_slides WHERE slide_type = ? ORDER BY uploaded_at DESC");
    $stmt->bind_param('s', $type);
    $stmt->execute();
    $res = $stmt->get_result();
    $slides[$type] = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Manage Slides</title>
<style>
  /* Reset */
  * {
    box-sizing: border-box;
  }
  body, html {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #0d1a2a; /* deep navy blue */
    color: #d4af37; /* gold */
    height: 100vh;
  }

  /* Layout */
  .dashboard {
    display: flex;
    height: 100vh;
  }
  nav.sidebar {
    width: 220px;
    background: linear-gradient(145deg, #0b1430, #192b55); /* metallic navy blue */
    color: #d4af37;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 10px rgba(0,0,0,0.7);
  }
  nav.sidebar h2 {
    text-align: center;
    padding: 1.5rem 1rem;
    margin: 0;
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 1.5px;
    border-bottom: 2px solid #b89525;
    text-shadow: 0 0 3px #d4af37;
  }
  nav.sidebar a {
    padding: 1rem 1.5rem;
    color: #d4af37;
    text-decoration: none;
    font-weight: 600;
    border-left: 4px solid transparent;
    transition: background 0.3s, border-left 0.3s, color 0.3s;
  }
  nav.sidebar a:hover, nav.sidebar a.active {
    background: #192b55;
    border-left: 4px solid #d4af37;
    color: #fff5c2;
    text-shadow: 0 0 5px #d4af37;
  }
  nav.sidebar a i {
    margin-right: 0.5rem;
  }

  /* Main content */
  main.content {
    flex: 1;
    padding: 2rem 3rem;
    overflow-y: auto;
    background: linear-gradient(135deg, #102543, #1f3a70);
    box-shadow: inset 0 0 15px #193c73cc;
    border-radius: 0 0 0 20px;
  }

  h1 {
    margin-top: 0;
    color: #d4af37;
    text-shadow: 0 0 7px #b89525;
  }

  /* Upload form */
  form.upload-form {
    background: #1c2a48;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 0 15px #b89525cc;
    margin-bottom: 2rem;
    max-width: 520px;
  }
  form.upload-form label {
    font-weight: 700;
    display: block;
    margin-bottom: 0.5rem;
    color: #f9e67a;
    text-shadow: 0 0 3px #d4af37;
  }
  form.upload-form select,
  form.upload-form input[type="file"] {
    width: 100%;
    padding: 0.65rem;
    margin-bottom: 1rem;
    border-radius: 8px;
    border: 1px solid #4a4a4a;
    background: #2a3a6a;
    color: #f9e67a;
    font-size: 1rem;
    box-shadow: inset 0 0 6px #1f2a4c;
    transition: border-color 0.3s;
  }
  form.upload-form select:focus,
  form.upload-form input[type="file"]:focus {
    border-color: #d4af37;
    outline: none;
    box-shadow: 0 0 8px #d4af37;
  }
  form.upload-form button {
    background: linear-gradient(45deg, #d4af37, #b89525);
    border: none;
    color: #102543;
    padding: 0.75rem 1.5rem;
    font-weight: 800;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 0 12px #d4af37;
    transition: background 0.3s, box-shadow 0.3s;
  }
  form.upload-form button:hover {
    background: linear-gradient(45deg, #b89525, #f2d164);
    box-shadow: 0 0 20px #f2d164;
  }

  .message {
    margin-bottom: 1rem;
    padding: 1rem;
    background: #253858;
    color: #f9e67a;
    border-radius: 8px;
    max-width: 520px;
    box-shadow: 0 0 12px #d4af37cc;
  }

  /* Slide sections */
  section.slide-section {
    margin-bottom: 3rem;
  }
  section.slide-section h2 {
    margin-bottom: 1rem;
    color: #d4af37;
    border-bottom: 2px solid #b89525;
    padding-bottom: 0.3rem;
    font-weight: 700;
    text-shadow: 0 0 5px #b89525;
  }
  .slides-container {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(140px,1fr));
    gap: 1rem;
  }
  .slide {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px #b89525aa;
    background: #20355c;
    cursor: default;
    transition: transform 0.3s;
  }
  .slide:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px #d4af37cc;
  }
  .slide img {
    width: 100%;
    height: 90px;
    object-fit: cover;
    display: block;
    border-radius: 10px;
  }
  .slide button.delete-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    background: #c0392b;
    border: none;
    color: white;
    font-weight: bold;
    font-size: 1rem;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.5);
    opacity: 0.9;
    transition: opacity 0.3s;
  }
  .slide button.delete-btn:hover {
    opacity: 1;
    box-shadow: 0 0 10px #c0392b;
  }

  /* Scrollbar for main */
  main.content::-webkit-scrollbar {
    width: 12px;
  }
  main.content::-webkit-scrollbar-track {
    background: #152e5f;
    border-radius: 10px;
  }
  main.content::-webkit-scrollbar-thumb {
    background: #d4af37;
    border-radius: 10px;
    box-shadow: inset 0 0 5px #b89525;
  }
  main.content::-webkit-scrollbar-thumb:hover {
    background: #f2d164;
  }

  /* Responsive */
  @media(max-width: 700px) {
    .dashboard {
      flex-direction: column;
    }
    nav.sidebar {
      width: 100%;
      flex-direction: row;
      overflow-x: auto;
      padding: 0.3rem 0;
      box-shadow: none;
    }
    nav.sidebar h2 {
      flex: 1 0 auto;
      font-size: 1.2rem;
      padding: 0.5rem 1rem;
      border-bottom: none;
      border-right: 2px solid #b89525;
      text-shadow: none;
    }
    nav.sidebar a {
      flex: 0 0 auto;
      padding: 1rem;
      border-left: none;
      border-bottom: 4px solid transparent;
    }
    nav.sidebar a:hover, nav.sidebar a.active {
      border-bottom: 4px solid #d4af37;
      border-left: none;
      background: transparent;
      color: #fff5c2;
      text-shadow: none;
    }
  }
</style>
</head>
<body>

<div class="dashboard" role="main">

  <nav class="sidebar" aria-label="Main navigation">
    <h2>Velvet Vogue Admin</h2>
    <a href="dashboard.php" class="active"><i class="fa fa-tachometer-alt"></i> Dashboard</a>
    <a href="manage_slides.php"><i class="fa fa-images"></i> Manage Slides</a>
    <a href="products.php"><i class="fa fa-box-open"></i> Products</a>
    <a href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a>
    <a href="users.php"><i class="fa fa-users"></i> Users</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </nav>

  <main class="content">
    <h1>Manage Login & Registration Slides</h1>

    <?php if($message): ?>
      <div class="message" role="alert"><?=htmlspecialchars($message)?></div>
    <?php endif; ?>

    <form class="upload-form" method="POST" enctype="multipart/form-data" aria-label="Upload slide image">
      <label for="slide_type">Select Slide Type:</label>
      <select name="slide_type" id="slide_type" required>
        <option value="login">Login Page</option>
        <option value="registration">Registration Page</option>
      </select>

      <label for="slide_image">Choose an image (JPG, PNG, WEBP):</label>
      <input type="file" name="slide_image" id="slide_image" required />

      <button type="submit">Upload Image</button>
    </form>

    <?php foreach ($slides as $type => $imgs): ?>
      <section class="slide-section" aria-label="<?= ucfirst($type) ?> Slides">
        <h2><?= ucfirst($type) ?> Page Slides</h2>
        <div class="slides-container">
          <?php if (count($imgs) === 0): ?>
            <p>No images uploaded yet.</p>
          <?php else: ?>
            <?php foreach ($imgs as $img): ?>
              <div class="slide" data-id="<?= $img['id'] ?>">
                <img src="../login_slides/<?= htmlspecialchars($img['filename']) ?>" alt="<?= ucfirst($type) ?> Slide Image" />
                <button class="delete-btn" aria-label="Delete image <?= $img['id'] ?>">&times;</button>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>

  </main>
</div>

<!-- FontAwesome CDN for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
  document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      const slideDiv = e.target.closest('.slide');
      const slideId = slideDiv.getAttribute('data-id');
      if(confirm('Are you sure you want to delete this image?')) {
        fetch('', {
          method: 'POST',
          headers: {'Content-Type':'application/x-www-form-urlencoded'},
          body: 'delete_id=' + encodeURIComponent(slideId)
        })
        .then(res => res.json())
        .then(data => {
          if(data.status === 'success') {
            slideDiv.remove();
          } else {
            alert('Delete failed: ' + data.message);
          }
        })
        .catch(() => alert('Error deleting image'));
      }
    });
  });
</script>

</body>
</html>
