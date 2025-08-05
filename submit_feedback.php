<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tesda_feedback";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Sanitize inputs
$date = date("Y-m-d");
$age = $_POST['age'] ?? '';
$name = $_POST['name'] ?? '';
$region = $_POST['region'] ?? '';
$office = $_POST['office'] ?? '';
$gender = $_POST['sex'] ?? '';
$transaction_nature = isset($_POST['nature_transaction'])? implode(", ", $_POST['nature_transaction']) : '';
$client_type = isset($_POST['kliyente']) ? implode(", ", $_POST['kliyente']) : '';
$service_type = isset($_POST['service_type']) ? implode(", ", $_POST['service_type']) : '';
$cc1 = isset($_POST['cc1']) ? implode(", ", $_POST['cc1']) : '';
$cc2 = isset($_POST['cc2']) ? implode(", ", $_POST['cc2']) : '';
$cc3 = isset($_POST['cc3']) ? implode(", ", $_POST['cc3']) : '';
$suggestions = $_POST['suggestions'] ?? '';
$email = $_POST['email'] ?? '';
$tesda_employee = $_POST['tesda_employee'] ?? '';

// Service Quality Dimensions (SQD)
$sqd = [];
for ($i = 0; $i <= 8; $i++) {
  $sqd["sqd$i"] = isset($_POST["sqd$i"]) ? intval($_POST["sqd$i"]) : 0;
}
$sqd_json = json_encode($sqd);

// Insert Feedback
$stmt = $conn->prepare("INSERT INTO feedback_responses 
(date, age, name, region, office, gender, transaction_nature, client_type, service_type, cc1, cc2, cc3, sqd, suggestions, email, tesda_employee)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sissssssssssssss",
  $date, $age, $name, $region, $office, $gender, $transaction_nature,
  $client_type, $service_type, $cc1, $cc2, $cc3, $sqd_json,
  $suggestions, $email, $tesda_employee
);

if ($stmt->execute()) {
  $last_id = $conn->insert_id;

  // Region map for numeric to Roman or acronym
  $region_map = ['7' => 'VII'];

  if (preg_match('/\b(\d{1,2})\b/', $region, $matches)) {
    $region_code = $matches[1];
    $region_abbr = $region_map[$region_code] ?? 'VII';
  } else {
    $region_clean = strtoupper(trim($region));
    $region_abbr = in_array($region_clean, $region_map) || in_array($region_clean, array_values($region_map))
      ? $region_clean
      : 'VII';
  }

  // Generate Control Number
  $control_no = $region_abbr . '-' . $date . '-' . str_pad($last_id, 3, '0', STR_PAD_LEFT);

  // Update the record with control_no
  $update = $conn->prepare("UPDATE feedback_responses SET control_no = ? WHERE id = ?");
  $update->bind_param("si", $control_no, $last_id);
  $update->execute();

  // ✅ Success UI
  echo "
  <style>
    body {
      background-color: #f4f7fc;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      text-align: center;
      width: 420px;
      animation: fadeIn 0.5s ease-in-out;
    }
    .card img {
      width: 80px;
      margin-bottom: 1rem;
    }
    .card h2 {
      color: #004085;
      margin-bottom: 10px;
    }
    .success-icon {
      font-size: 3rem;
      color: #28a745;
      margin-bottom: 15px;
    }
    .control-number {
      background: #e9f5ff;
      color: #004085;
      padding: 8px;
      border-radius: 6px;
      font-weight: bold;
      margin: 10px 0;
    }
    a.button {
      display: inline-block;
      padding: 10px 18px;
      background: #004085;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
      transition: 0.3s;
    }
    a.button:hover {
      background: #0056b3;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  <div class='card'>
    <img src='assets/Untitled design.png' alt='TESDA Logo'>
    <div class='success-icon'>✅</div>
    <h2>Feedback Submitted!</h2>
    <p>Thank you for helping TESDA improve its services.</p>
    <div class='control-number'>Control No: $control_no</div>
    <a href='index.php' class='button'>Return to Form</a>
  </div>
  ";
} else {
  // ❌ Error UI
  echo "
  <style>
    body {
      background-color: #f4f7fc;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      text-align: center;
      width: 420px;
      animation: fadeIn 0.5s ease-in-out;
    }
    .card img {
      width: 80px;
      margin-bottom: 1rem;
    }
    .error-icon {
      font-size: 3rem;
      color: #dc3545;
      margin-bottom: 15px;
    }
    h2 { color: #dc3545; }
    p { color: #333; }
    a.button {
      display: inline-block;
      padding: 10px 18px;
      background: #004085;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
      transition: 0.3s;
    }
    a.button:hover {
      background: #0056b3;
    }
  </style>

  <div class='card'>
    <img src='tesda-logo.png' alt='TESDA Logo'>
    <div class='error-icon'>❌</div>
    <h2>Submission Failed</h2>
    <p>" . htmlspecialchars($stmt->error) . "</p>
    <a href='index.php' class='button'>Try Again</a>
  </div>
  ";
}

$stmt->close();
$conn->close();
?>
