<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['user'])) {
  header("Location: dashboard.php");
  exit();
}

$error = isset($_GET['error']) ? "Invalid username or password." : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>TESDA Bohol | Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Poppins', sans-serif;
      background-color: #eaf6ff;
      overflow: hidden;
    }

    .hero {
      height: 100vh;
      background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e') no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.6), rgba(0,0,0,0.2));
    }

    .tesda-logo {
      position: absolute;
      top: 25px;
      left: 30px;
      width: 60px;
      opacity: 0.25;
      animation: floatLogo 6s ease-in-out infinite;
      z-index: 1;
    }

    @keyframes floatLogo {
      0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.2; }
      50%      { transform: translateY(-12px) rotate(1deg); opacity: 0.3; }
    }

    .login-box {
      position: relative;
      background: rgba(255, 255, 255, 0.96);
      padding: 2rem 2.5rem;
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.25);
      z-index: 2;
      max-width: 420px;
      width: 100%;
      animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
      0% { transform: translateY(30px); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
    }

    .login-box h2 {
      text-align: center;
      font-weight: 700;
      color: #002147;
      margin-bottom: 0.75rem;
    }

    .subtext {
      text-align: center;
      font-size: 0.9rem;
      color: #555;
      margin-bottom: 1.5rem;
    }

    .login-box input {
      width: 100%;
      padding: 0.65rem 1rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 50px;
      font-size: 0.95rem;
      transition: border 0.2s;
    }

    .login-box input:focus {
      outline: none;
      border-color: #0073e6;
      box-shadow: 0 0 0 3px rgba(0,115,230,0.2);
    }

    .login-box button {
      width: 100%;
      padding: 0.65rem;
      background-color: #0073e6;
      color: #fff;
      border: none;
      border-radius: 50px;
      font-weight: 600;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .login-box button:hover {
      background-color: #005bb5;
      transform: scale(1.03);
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }

    .footer {
      position: absolute;
      bottom: 20px;
      width: 100%;
      text-align: center;
      font-size: 0.9rem;
      color: white;
    }

    .footer a {
      color: #00c3ff;
      text-decoration: none;
      margin-left: 5px;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .login-box {
        padding: 1.5rem 1.5rem;
        margin: 1rem;
      }

      .tesda-logo {
        width: 50px;
        left: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="hero">
    <img src="../assets/Untitled design.png" alt="TESDA Logo" class="tesda-logo">

    <div class="login-box">
      <h2>TESDA Admin Login</h2>
      <div class="subtext">
        Access to this system is restricted to authorized TESDA personnel only.
        <br><em>Empowering progress through efficient service and data integrity.</em>
      </div>

      <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" action="../includes/auth.php">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
      </form>
    </div>

    <div class="footer">
      &copy; <?= date('Y') ?> TESDA Bohol. All rights reserved.
      <a href="./developers.html" target="_blank">Developers</a>
    </div>
  </div>

</body>
</html>
