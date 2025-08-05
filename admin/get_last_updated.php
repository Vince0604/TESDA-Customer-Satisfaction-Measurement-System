<?php
include('../includes/db.php');

$selected_office = isset($_GET['office']) ? $_GET['office'] : '';

if ($selected_office !== '') {
  $stmt = $conn->prepare("SELECT MAX(submitted_at) as last_update FROM feedback_responses WHERE office = ?");
  $stmt->bind_param("s", $selected_office);
  $stmt->execute();
  $stmt->bind_result($lastUpdate);
  $stmt->fetch();
  $stmt->close();
} else {
  $result = $conn->query("SELECT MAX(submitted_at) as last_update FROM feedback_responses");
  $row = $result->fetch_assoc();
  $lastUpdate = $row['last_update'];
}

echo $lastUpdate ?: '';
