<?php 

session_start();

// 👇 Prevent access if not logged in
if (!isset($_SESSION['user'])) {
  header("Location: ../admin/login.php");
  exit();
}

// 👇 Prevent browser caching so back button doesn't show this page after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");



include('sidebar.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

  <title>Printable Forms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8fafc;
    }
    .content {
      padding: 30px;
      flex-grow: 1;
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      cursor: pointer;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body class="d-flex flex-column flex-md-row">
  <!-- Main Content -->
  <div class="content container">
    <h2 class="mb-4">🖨️ Printable Reports</h2>
    <div class="row g-4">
      <div class="col-md-6">
        <a href="print_feedback_form.php" target="_blank" class="text-decoration-none text-dark">
          <div class="card p-4">
            <h4>📝 Blank Feedback Form</h4>
            <p class="text-muted">Print a blank client satisfaction feedback form.</p>
          </div>
        </a>
      </div>
    </div>
  </div>


  <script>
  // Force reload if page is loaded from back/forward cache
  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      window.location.reload();
    }
  });
  
  </script>
</body>
</html>

