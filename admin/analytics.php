<?php

session_start();

// 🔐 Redirect if not logged in
if (!isset($_SESSION['user'])) {
  header("Location: ../admin/login.php");
  exit();
}

// 🚫 Prevent browser from caching this page
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");



include('../includes/db.php');
$current_page = basename($_SERVER['PHP_SELF']);

$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');

$months = [
  '01' => 'January', '02' => 'February', '03' => 'March',
  '04' => 'April', '05' => 'May', '06' => 'June',
  '07' => 'July', '08' => 'August', '09' => 'September',
  '10' => 'October', '11' => 'November', '12' => 'December'
];

$year_result = $conn->query("SELECT DISTINCT YEAR(date) as year FROM feedback_responses ORDER BY year DESC");
$years = [];
while ($yr = $year_result->fetch_assoc()) {
  $years[] = $yr['year'];
}

$results = $conn->query("
  SELECT * FROM feedback_responses 
  WHERE MONTH(date) = '$selected_month' AND YEAR(date) = '$selected_year'
");

$gender = ['Female' => 0, 'Male' => 0, 'Did not specify' => 0];
$age_groups = ['19 or lower' => 0, '20-34' => 0, '35-49' => 0, '50-64' => 0, '65 or higher' => 0, 'Did not specify' => 0];
$client_types = ['Citizen' => 0, 'Business' => 0, 'Government' => 0, 'Did not specify' => 0];
$services = [
  'Assessment and Certification' => 0,
  'Program Registration' => 0,
  'Training' => 0,
  'Scholarship' => 0,
  'Administrative' => 0,
  'Others' => 0
];
$natures = ['Inquiry' => 0, 'Complaint' => 0];

$sqd_labels = [
  'sqd0' => 'SQD 0', 'sqd1' => 'SQD 1', 'sqd2' => 'SQD 2',
  'sqd3' => 'SQD 3', 'sqd4' => 'SQD 4', 'sqd5' => 'SQD 5',
  'sqd6' => 'SQD 6', 'sqd7' => 'SQD 7', 'sqd8' => 'SQD 8',
];
$sqd_summary = [];
foreach ($sqd_labels as $key => $label) {
  $sqd_summary[$label] = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 'N/A' => 0];
}

while ($row = $results->fetch_assoc()) {
  $g = ucfirst(strtolower($row['gender']));
  $gender[$g] = ($gender[$g] ?? $gender['Did not specify']) + 1;

  $age = (int)$row['age'];
  if ($age <= 0) $age_groups['Did not specify']++;
  elseif ($age <= 19) $age_groups['19 or lower']++;
  elseif ($age <= 34) $age_groups['20-34']++;
  elseif ($age <= 49) $age_groups['35-49']++;
  elseif ($age <= 64) $age_groups['50-64']++;
  else $age_groups['65 or higher']++;

  $ctype = ucfirst(strtolower(trim($row['client_type'])));
  $client_types[$ctype] = ($client_types[$ctype] ?? $client_types['Did not specify']) + 1;

  $stype = strtolower($row['service_type']);
  $matched = false;
  foreach ($services as $key => $_) {
    if (stripos($stype, strtolower($key)) !== false) {
      $services[$key]++;
      $matched = true;
      break;
    }
  }
  if (!$matched) $services['Others']++;

  $nature_field = trim($row['transaction_nature'] ?? '');
  $nature_values = $nature_field === '' ? ['Inquiry'] : array_map('trim', explode(',', $nature_field));
  foreach ($nature_values as $nature) {
    if (!isset($natures[$nature])) $natures[$nature] = 0;
    $natures[$nature]++;
  }

  $sqd_data = json_decode($row['sqd'], true);
  if (is_array($sqd_data)) {
    foreach ($sqd_labels as $sqd_key => $label) {
      $score = isset($sqd_data[$sqd_key]) ? (int)$sqd_data[$sqd_key] : 0;
      if ($score >= 1 && $score <= 5) $sqd_summary[$label][$score]++;
      else $sqd_summary[$label]['N/A']++;
    }
  }
}

$total_responses = array_sum($gender);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Analytics Report</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .content {
      flex-grow: 1;
      padding: 30px;
    }
    .card {
      margin-bottom: 2rem;
      border: none;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
      border-radius: 10px;
    }
    .card-header {
      background-color: #002147;
      color: white;
      font-weight: 600;
    }
    table th {
      background-color: #0d6efd;
      color: white;
    }
    .fw-bold td {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    .report-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }
    .report-header h3 {
      font-weight: 700;
      color: #002147;
    }
    .filters {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
    }
    .filters select {
      min-width: 140px;
      border-radius: 30px;
      padding: 6px 20px;
    }
    .btn-print {
      border-radius: 30px;
      padding: 6px 20px;
    }
    .report-period {
      font-size: 1rem;
      margin-bottom: 1.5rem;
    }
    @media print {
      body * {
        visibility: hidden;
      }
      #reportTables, #reportTables * {
        visibility: visible;
      }
      #reportTables {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
      }
      @page {
        size: 8.13in 5in landscape;
        margin: 1cm;
      }
    }
  </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="content container-fluid">
  <div class="report-header">
    <h3>📄 Summary Feedback Report Gathered Through Face to Face and Online Transactions</h3>
    <div class="filters">
      <form id="filterForm" class="d-flex flex-wrap gap-2 align-items-center">
        <select name="month" id="monthSelect" class="form-select">
          <?php foreach ($months as $num => $name): ?>
            <option value="<?= $num ?>" <?= $selected_month == $num ? 'selected' : '' ?>><?= $name ?></option>
          <?php endforeach; ?>
        </select>
        <select name="year" id="yearSelect" class="form-select">
          <?php foreach ($years as $year): ?>
            <option value="<?= $year ?>" <?= $selected_year == $year ? 'selected' : '' ?>><?= $year ?></option>
          <?php endforeach; ?>
        </select>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-print">
          🖨️ Print Report
        </button>
      </form>
    </div>
  </div>

  <p class="report-period"><strong>Period Covered:</strong> <span class="badge bg-secondary"><?= $months[$selected_month] . " " . $selected_year ?></span></p>

  <div id="reportTables">
    <?php
    function renderTable($title, $thead, $rows) {
      echo '<div class="card"><div class="card-header">' . $title . '</div><div class="table-responsive"><table class="table table-bordered">';
      echo '<thead><tr>';
      foreach ($thead as $th) echo "<th>$th</th>";
      echo '</tr></thead><tbody>';
      foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $td) echo "<td>$td</td>";
        echo '</tr>';
      }
      echo '</tbody></table></div></div>';
    }

    $rows = [];
    foreach ($gender as $label => $count) {
      $rows[] = [$label, $count, 0, $count, $count];
    }
    $rows[] = ['Total', $total_responses, 0, $total_responses, $total_responses];
    renderTable("A. Total Number of Customers Served by Gender", ['Sex', 'No. of Responses', 'Internal', 'External', 'Overall'], $rows);

    $rows = [];
    foreach ($age_groups as $label => $count) {
      $rows[] = [$label, $count, 0, $count, $count];
    }
    $rows[] = ['Total', $total_responses, 0, $total_responses, $total_responses];
    renderTable("B. Distribution of Customers by Age Group", ['Age Group', 'No. of Responses', 'Internal', 'External', 'Overall'], $rows);

    $rows = [];
    foreach ($client_types as $label => $count) {
      $rows[] = [$label, $count, 0, $count, $count];
    }
    $rows[] = ['Total', $total_responses, 0, $total_responses, $total_responses];
    renderTable("C. Total Number of Customers by Customer Type", ['Customer Type', 'No. of Responses', 'Internal', 'External', 'Overall'], $rows);

    $rows = [];
    foreach ($services as $label => $count) {
      $rows[] = [$label, $count, 0, $count, $count];
    }
    $rows[] = ['Total', $total_responses, 0, $total_responses, $total_responses];
    renderTable("D. Total Number of Customers by Type of Transaction", ['Type of Transaction', 'No. of Responses', 'Internal', 'External', 'Overall'], $rows);

    $rows = [];
    foreach ($natures as $label => $count) {
      $rows[] = [$label, $count];
    }
    $rows[] = ['Total', array_sum($natures)];
    renderTable("E. Total Number of Customers by Nature of Transaction", ['Nature of Transaction', 'Total Transactions'], $rows);

    echo '<div class="card"><div class="card-header">F. Summary of Client Feedback Ratings</div><div class="table-responsive"><table class="table table-bordered">';
    echo '<thead><tr><th>SQD</th><th>5</th><th>4</th><th>3</th><th>2</th><th>1</th><th>N/A</th><th>Total</th></tr></thead><tbody>';
    foreach ($sqd_summary as $dimension => $ratings) {
      $total = 0;
      echo "<tr><td>$dimension</td>";
      for ($i = 5; $i >= 1; $i--) {
        echo "<td>{$ratings[$i]}</td>";
        $total += $ratings[$i];
      }
      $na = $ratings['N/A'];
      $total += $na;
      echo "<td>$na</td><td>$total</td></tr>";
    }
    echo '</tbody></table></div></div>';
    ?>
  </div>
</div>

<script>
function loadAnalytics(month, year) {
  const url = `analytics.php?month=${month}&year=${year}`;
  fetch(url)
    .then(res => res.text())
    .then(html => {
      const temp = document.createElement('div');
      temp.innerHTML = html;
      const updated = temp.querySelector('#reportTables');
      if (updated) {
        document.querySelector('#reportTables').innerHTML = updated.innerHTML;
      }
    });
}
document.getElementById('monthSelect').addEventListener('change', () => {
  const m = document.getElementById('monthSelect').value;
  const y = document.getElementById('yearSelect').value;
  loadAnalytics(m, y);
});
document.getElementById('yearSelect').addEventListener('change', () => {
  const m = document.getElementById('monthSelect').value;
  const y = document.getElementById('yearSelect').value;
  loadAnalytics(m, y);
});
setInterval(() => {
  const m = document.getElementById('monthSelect').value;
  const y = document.getElementById('yearSelect').value;
  loadAnalytics(m, y);
}, 30000);


// Force reload if page is loaded from back/forward cache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      window.location.reload();
    }
  });
</script>
</body>
</html>
