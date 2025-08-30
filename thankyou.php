<?php
header("refresh:3; url=index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Thank You - Velvet Vogue</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap');

    body {
      margin: 0;
      height: 100vh;
      background: linear-gradient(135deg, #1a2a45, #2a3e6a);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: #d4af37; /* gold */
      font-family: 'Poppins', sans-serif;
      animation: fadeIn 1.5s ease forwards;
      text-align: center;
      padding: 0 1rem;
    }

    h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      text-shadow: 0 0 8px #f1c40f;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      color: #f1c40fcc;
    }

    .checkmark {
      font-size: 5rem;
      color: #f1c40f;
      text-shadow: 0 0 10px #f1c40f;
      margin-bottom: 1.5rem;
      animation: pulse 2s infinite;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
  </style>
</head>
<body>
  <div class="checkmark">&#10004;</div>
  <h2>Thank You for Your Order!</h2>
  <p>You will be redirected to the homepage shortly...</p>
</body>
</html>
