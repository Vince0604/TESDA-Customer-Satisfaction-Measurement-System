<?php
include('../includes/db.php');

$selected_office = isset($_GET['office']) ? $_GET['office'] : '';

if ($selected_office !== '') {
  $stmt = $conn->prepare("SELECT * FROM feedback_responses WHERE office = ? ORDER BY submitted_at DESC");
  $stmt->bind_param("s", $selected_office);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query("SELECT * FROM feedback_responses ORDER BY submitted_at DESC");
}

$data = [];

while ($row = $result->fetch_assoc()) {
  // Decode SQD
  $sqd = array_fill(0, 9, '');
  $sqd_data = json_decode($row['sqd'], true);

  if (is_array($sqd_data)) {
    foreach ($sqd_data as $key => $val) {
      if (preg_match('/sqd([0-8])/', $key, $m)) {
        $sqd[(int)$m[1]] = $val;
      } elseif (is_numeric($key)) {
        $sqd[(int)$key] = $val;
      }
    }
  }

  $data[] = [
    'id' => $row['id'],
    'control_no' => $row['control_no'],
    'date' => $row['date'],
    'name' => $row['name'],
    'gender' => $row['gender'],
    'transaction_nature' => $row['transaction_nature'], // ✅ Added
    'client_type' => $row['client_type'],
    'service_type' => $row['service_type'],
    'office' => $row['office'],
    'cc1' => $row['cc1'],
    'cc2' => $row['cc2'],
    'cc3' => $row['cc3'],
    'sqd0' => $sqd[0],
    'sqd1' => $sqd[1],
    'sqd2' => $sqd[2],
    'sqd3' => $sqd[3],
    'sqd4' => $sqd[4],
    'sqd5' => $sqd[5],
    'sqd6' => $sqd[6],
    'sqd7' => $sqd[7],
    'sqd8' => $sqd[8],
    'suggestions' => $row['suggestions'],
    'email' => $row['email'],
    'tesda_employee' => $row['tesda_employee']
  ];
}

header('Content-Type: application/json');
echo json_encode($data);
