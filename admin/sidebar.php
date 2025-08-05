<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
  .sidebar {
    position: sticky;
    top: 0;
    height: 100vh;
    width: 250px;
    background-color: #002147;
    color: white;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    padding: 20px 0;
    z-index: 1000;
  }

  .sidebar h4 {
    font-weight: bold;
    text-align: center;
    margin-bottom: 2rem;
    font-size: 1.25rem;
  }

  .sidebar a {
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    display: block;
    font-size: 0.95rem;
    transition: 0.2s;
  }

  .sidebar a:hover,
  .sidebar a.active {
    background-color: #004080;
  }

  .sidebar .mt-auto {
    margin-top: auto;
  }
</style>

<div class="sidebar">
  <h4>📊 TESDA Admin</h4>
  <a href="dashboard.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">🏠 Home</a>
  <a href="feedback_records.php" class="<?= $current_page === 'feedback_records.php' ? 'active' : '' ?>">📋 Feedback Records</a>
  <a href="analytics.php" class="<?= $current_page === 'analytics.php' ? 'active' : '' ?>">📈 Analytics</a>
  <a href="printables.php" class="<?= $current_page === 'printables.php' ? 'active' : '' ?>">🖨️ Printable Forms</a>
  <a href="logout.php" class="mt-auto">🚪 Logout</a>
</div>
