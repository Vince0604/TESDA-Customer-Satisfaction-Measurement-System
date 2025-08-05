<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>TESDA Bohol | Admin Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
      background-color: #eaf6ff;
      color: #002147;
      position: relative;
    }

    body {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .hero {
      background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e') no-repeat center center;
      background-size: cover;
      flex: 1;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.6), rgba(0,0,0,0.2));
    }

    .hero-content {
      position: relative;
      text-align: center;
      color: #fff;
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
      z-index: 1;
    }

    .hero-content img.logo-top {
      width: 100px;
      margin-bottom: 1.5rem;
      animation: floatLogo 6s ease-in-out infinite;
      opacity: 0.95;
    }

    .hero-content h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 1rem;
    }

    .hero-content p {
      font-size: 1.2rem;
      font-weight: 400;
      max-width: 700px;
      margin: 0 auto 2rem;
    }

    .btn-login {
      background-color: #0073e6;
      color: #fff;
      padding: 0.75rem 2rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #005bb5;
      transform: scale(1.05);
    }

    .badge-top {
      position: absolute;
      top: 20px;
      right: 20px;
      background: #ffc107;
      color: #002147;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 30px;
      z-index: 2;
    }

    footer {
      background: #002147;
      color: white;
      text-align: center;
      padding: 1rem;
    }

    footer a {
      color: #00c3ff;
      text-decoration: none;
      font-weight: 500;
      margin-left: 10px;
    }

    @keyframes floatLogo {
      0%   { transform: translateY(0) rotate(0deg); }
      50%  { transform: translateY(-10px) rotate(2deg); }
      100% { transform: translateY(0) rotate(0deg); }
    }

    @media (max-width: 768px) {
      .hero-content img.logo-top {
        width: 70px;
      }

      .hero-content h1 {
        font-size: 2.5rem;
      }

      .hero-content p {
        font-size: 1rem;
        padding: 0 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="hero">
    <div class="badge-top">🔒 Authorized Personnel Only</div>

    <div class="hero-content">
      <!-- TESDA logo above title -->
      <img src="../assets/Untitled design.png" alt="TESDA Logo" class="logo-top">
      <h1>TESDA BOHOL CSM ADMIN</h1>
      <p>
        Welcome to the official administrative portal of TESDA Bohol's Customer Satisfaction Measurement. This secure gateway is exclusively for authorized personnel to manage feedback, analyze data, and improve service quality for the community.
      </p>
      <a href="login.php" class="btn-login">Proceed to Secure Login</a>
    </div>
  </div>

  <footer>
    &copy; <?= date('Y') ?> TESDA Bohol. All rights reserved.
    <a href="./developers.html" target="_blank">Developers</a>
  </footer>


</body>
</html>
