<?php
include 'php/db.php';

$slidesResult = $conn->query("SELECT filename FROM login_slides WHERE slide_type = 'registration' ORDER BY uploaded_at DESC");
$slides = [];
if ($slidesResult) {
  while ($row = $slidesResult->fetch_assoc()) {
    $slides[] = $row['filename'];
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register | Velvet Vogue</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #1a2a45;
      color: #f1c40f;
      margin: 0; padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow: hidden;
    }
    .container {
      background: #344f7a;
      border-radius: 10px;
      width: 900px;
      display: flex;
      overflow: hidden;
      box-shadow: 0 4px 30px rgba(0,0,0,0.3);
    }
    .slides {
      flex: 1;
      position: relative;
      overflow: hidden;
      background: #2a3e6a;
    }
    .slides img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: absolute;
      top: 0; left: 0;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    .slides img.active {
      opacity: 1;
      position: relative;
    }
    .register-form {
      flex: 1;
      padding: 2rem;
      background: #1b2a45;
      display: flex;
      flex-direction: column;
      justify-content: center;
      color: #f1c40f;
    }
    .register-form h2 {
      margin-bottom: 2rem;
    }
    label {
      margin-top: 1rem;
      font-weight: bold;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.6rem;
      border-radius: 5px;
      border: none;
      margin-top: 0.4rem;
      font-size: 1rem;
    }
    button {
      margin-top: 1.8rem;
      padding: 0.8rem;
      background: #f1c40f;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      color: #1b2a45;
      font-size: 1.1rem;
      transition: background 0.3s;
    }
    button:hover {
      background: #d4af37;
    }
    .login-link {
      margin-top: 1.5rem;
      text-align: center;
    }
    .login-link a {
      color: #f1c40f;
      font-weight: bold;
      text-decoration: none;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container" aria-label="Registration and slideshow container">

    <div class="slides" aria-label="Registration page slideshow">
      <?php if (count($slides) > 0): ?>
        <?php foreach ($slides as $i => $slide): ?>
          <img src="login_slides/<?= htmlspecialchars($slide) ?>" alt="Slide Image <?= $i + 1 ?>" class="<?= $i === 0 ? 'active' : '' ?>" />
        <?php endforeach; ?>
      <?php else: ?>
        <p style="padding:1rem; color:#f1c40f;">No slides uploaded yet.</p>
      <?php endif; ?>
    </div>

    <form class="register-form" method="POST" action="php/auth-register.php" novalidate>
      <h2>Register as Customer</h2>

      <label for="name">Full Name</label>
      <input id="name" type="text" name="name" required autocomplete="name" />

      <label for="email">Email</label>
      <input id="email" type="email" name="email" required autocomplete="email" />

      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autocomplete="new-password" />

      <label for="confirm_password">Confirm Password</label>
      <input id="confirm_password" type="password" name="confirm_password" required autocomplete="new-password" />

      <button type="submit" aria-label="Register">Register</button>

      <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </form>
  </div>

  <script>
    // Simple slideshow
    const slides = document.querySelectorAll('.slides img');
    let currentIndex = 0;

    if (slides.length > 1) {
      setInterval(() => {
        slides[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % slides.length;
        slides[currentIndex].classList.add('active');
      }, 4000);
    }
  </script>

</body>
</html>
