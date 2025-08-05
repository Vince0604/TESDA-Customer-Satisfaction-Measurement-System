<?php
header('Content-Type: application/json');
include('../includes/db.php');

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

if (!$data || !isset($data['mode'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$mode = $data['mode'];

if ($mode === 'selected') {
    // Validate IDs
    if (!isset($data['ids']) || !is_array($data['ids']) || count($data['ids']) === 0) {
        echo json_encode(['status' => 'error', 'message' => 'No IDs provided']);
        exit;
    }

    // Sanitize IDs (integers only)
    $ids = array_map('intval', $data['ids']);
    $idList = implode(',', $ids);

    // Execute delete query
    $query = "DELETE FROM feedback_responses WHERE id IN ($idList)";
    if ($conn->query($query)) {
        echo json_encode(['status' => 'success', 'message' => count($ids) . ' record(s) deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid delete mode']);
}
?>
