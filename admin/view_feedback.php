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




include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "No feedback ID provided.";
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM feedback_responses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Feedback not found.";
    exit;
}

// Decode SQD JSON
$sqd_data = !empty($data['sqd']) ? json_decode($data['sqd'], true) : [];

// Decode multiple selections
$nature_transaction = !empty($data['transaction_nature']) ? explode(", ", $data['transaction_nature']) : [];
$client_type = !empty($data['client_type']) ? explode(", ", $data['client_type']) : [];
$service_type = !empty($data['service_type']) ? explode(", ", $data['service_type']) : [];
$cc1 = !empty($data['cc1']) ? explode(", ", $data['cc1']) : [];
$cc2 = !empty($data['cc2']) ? explode(", ", $data['cc2']) : [];
$cc3 = !empty($data['cc3']) ? explode(", ", $data['cc3']) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>View Feedback</title>
<link rel="stylesheet" href="../style.css" />
<style>
    .selected-bold {
        font-weight: bold;
        color: #2b6cb0; /* Blue for emphasis */
    }
    input[disabled], select[disabled], textarea[disabled] {
        background: #f5f5f5;
        color: #333;
    }
    .form-inline label, .form-grid label {
        display: block;
        margin-bottom: 5px;
    }
    /* Added flex to header to align logo and title */
    .form-header {
        display: flex;
        align-items: center;
        gap: 12px; /* space between logo and title */
        margin-bottom: 1rem;
    }
    .form-header img {
        height: 50px; /* adjust as needed */
        object-fit: contain;
    }
    /* Style for buttons container */
    .form-actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn {
        background-color: #2b6cb0;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        font-size: 1rem;
        cursor: pointer;
        display: inline-block;
        text-align: center;
    }
    .btn:hover {
        background-color: #1e4e8c;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body class="body">

<div class="form-container">
    <div class="form-header">
        <img src="../assets/Untitled design.png" alt="TESDA Logo" />
        <h1>TESDA Client Satisfaction Measurement Form</h1>
        <div class="form-meta">
            <div><strong>Control No:</strong> <?= htmlspecialchars($data['control_no'] ?? 'N/A') ?></div>
            <div><strong>Date:</strong> <?= htmlspecialchars($data['date'] ?? 'N/A') ?></div>
        </div>
    </div>

    <form class="form">

        <!-- Name, Age, Sex -->
        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" class="input" value="<?= htmlspecialchars($data['name'] ?? '') ?>" disabled />
            </div>
            <div class="form-group">
                <label>Age</label>
                <input type="number" class="input" value="<?= htmlspecialchars($data['age'] ?? '') ?>" disabled />
            </div>
            <div class="form-group">
                <label>Sex</label>
                <select class="input" disabled>
                    <option <?= ($data['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option <?= ($data['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
        </div>

        <!-- Region and Office -->
        <div class="form-row">
            <div class="form-group">
                <label>Region</label>
                <input type="text" class="input" value="<?= htmlspecialchars($data['region'] ?? '') ?>" disabled />
            </div>
            <div class="form-group">
                <label>Office</label>
                <input type="text" class="input" value="<?= htmlspecialchars($data['office'] ?? '') ?>" disabled />
            </div>
        </div>

        <!-- Nature of Transaction -->
        <div class="form-group">
            <label>Nature of Transaction</label>
            <div class="form-inline">
                <?php
                $nature_options = ["Inquiry", "Complaint"];
                foreach ($nature_options as $opt) {
                    $checked = in_array($opt, $nature_transaction) ? 'checked' : '';
                    $bold = $checked ? 'class="selected-bold"' : '';
                    echo "<label><input type='checkbox' $checked disabled> <span $bold>$opt</span></label>";
                }
                ?>
            </div>
        </div>

        <!-- Client Type -->
        <div class="form-group">
            <label>Type of Client</label>
            <div class="form-inline">
                <?php
                $client_options = ["Citizen", "Business", "Government"];
                foreach ($client_options as $opt) {
                    $checked = in_array($opt, $client_type) ? 'checked' : '';
                    $bold = $checked ? 'class="selected-bold"' : '';
                    echo "<label><input type='checkbox' $checked disabled> <span $bold>$opt</span></label>";
                }
                ?>
            </div>
        </div>

        <!-- Service Type -->
        <div class="form-group">
            <label>Type of Service</label>
            <div class="form-grid">
                <?php
                $services = ["Assessment and Certification", "Program Registration", "Training", "Scholarship", "Administrative", "Others"];
                foreach ($services as $s) {
                    $checked = in_array($s, $service_type) ? 'checked' : '';
                    $bold = $checked ? 'class="selected-bold"' : '';
                    echo "<label><input type='checkbox' $checked disabled> <span $bold>$s</span></label>";
                }
                ?>
            </div>
        </div>

        <hr />

        <!-- Citizens Charter -->
        <div class="section">
            <h2>Citizens Charter</h2>
            <p><strong>CC1:</strong></p>
            <?php
            $cc1_options = [
                "1" => "I know the Citizens Charter and I saw it in the office I visited.",
                "2" => "I know the Citizens Charter but I did not see it in the office I visited.",
                "3" => "I learned about the Citizens Charter by seeing it in the office.",
                "4" => "I don't know what a Citizens Charter is and I didn't see one at the office I went to."
            ];
            foreach ($cc1_options as $val => $text) {
                $checked = in_array($val, $cc1) ? 'checked' : '';
                $bold = $checked ? 'class="selected-bold"' : '';
                echo "<label><input type='checkbox' $checked disabled> <span $bold>$text</span></label><br />";
            }
            ?>

            <p><strong>CC2:</strong></p>
            <?php
            $cc2_options = [
                "1" => "Easy to see",
                "2" => "Somewhat easy to see",
                "3" => "Hard to see",
                "4" => "Not Seen",
                "5" => "N/A"
            ];
            foreach ($cc2_options as $val => $text) {
                $checked = in_array($val, $cc2) ? 'checked' : '';
                $bold = $checked ? 'class="selected-bold"' : '';
                echo "<label><input type='checkbox' $checked disabled> <span $bold>$text</span></label><br />";
            }
            ?>

            <p><strong>CC3:</strong></p>
            <?php
            $cc3_options = [
                "1" => "Very helpful",
                "2" => "Helpful",
                "3" => "Not helpful",
                "4" => "N/A"
            ];
            foreach ($cc3_options as $val => $text) {
                $checked = in_array($val, $cc3) ? 'checked' : '';
                $bold = $checked ? 'class="selected-bold"' : '';
                echo "<label><input type='checkbox' $checked disabled> <span $bold>$text</span></label><br />";
            }
            ?>
        </div>

        <hr />

        <!-- SQD Table -->
        <div class="rating-table-wrapper">
            <h2 class="section-title">Service Quality Dimensions</h2>
            <table class="rating-table">
                <thead>
                    <tr>
                        <th>Statement</th>
                        <th>😊 5</th>
                        <th>🙂 4</th>
                        <th>😐 3</th>
                        <th>🙁 2</th>
                        <th>😠 1</th>
                        <th>❓ 0</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqd_labels = [
                        "I was satisfied with the service I received from the office I visited.",
                        "The time I spent processing my transaction was reasonable.",
                        "The office complied with the required documents based on the information provided.",
                        "The steps in the process, including payment, were easy and simple.",
                        "I easily obtained information about my transaction from the office or its website.",
                        "I paid a reasonable amount for my transaction. (If free, choose N/A)",
                        "I felt that everyone was treated fairly and equally.",
                        "The staff treated me with respect and were willing to help.",
                        "I received the required service, or if denied, it was clearly explained."
                    ];

                    for ($i = 0; $i <= 8; $i++):
                        $selected = $sqd_data["sqd$i"] ?? null;
                    ?>
                    <tr>
                        <td><?= $i . ". " . $sqd_labels[$i] ?></td>
                        <?php for ($val = 5; $val >= 0; $val--): ?>
                            <td>
                                <input type="radio" name="sqd<?= $i ?>" value="<?= $val ?>" <?= ($selected == $val) ? 'checked' : '' ?> disabled />
                                <?php if ($selected == $val): ?>
                                    <span class="selected-bold"><?= $val ?></span>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <hr />

        <!-- Suggestions -->
        <div class="section">
            <h2>Suggestions</h2>
            <textarea class="input textarea" disabled><?= htmlspecialchars($data['suggestions'] ?? '') ?></textarea>
            <p><strong>Email:</strong> <?= htmlspecialchars($data['email'] ?? '') ?></p>
            <p><strong>TESDA Employee:</strong> <?= htmlspecialchars($data['tesda_employee'] ?? '') ?></p>
        </div>

    <div class="form-actions">
    <a href="feedback_records.php" class="btn">Back to Records</a>
    <button type="button" class="btn" id="exportJpgBtn">Export JPG</button>
    <button type="button" class="btn" id="printBtn">Print</button>
    </div>


    </form>
</div>

<script>
document.getElementById('exportJpgBtn').addEventListener('click', function() {
    const container = document.querySelector('.form-container');
    html2canvas(container, {scale: 2}).then(canvas => {
        const imgData = canvas.toDataURL('image/jpeg', 1.0);
        const link = document.createElement('a');
        link.href = imgData;
        link.download = 'feedback_<?= htmlspecialchars($data['control_no'] ?? 'unknown') ?>.jpg';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
});

// ✅ Print Button Logic
document.getElementById('printBtn').addEventListener('click', function() {
    const container = document.querySelector('.form-container');
    html2canvas(container, {scale: 2}).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print Feedback</title>
                    <style>
                        body { margin: 0; text-align: center; }
                        img { max-width: 100%; height: auto; }
                    </style>
                </head>
                <body>
                    <img src="${imgData}" />
                    <script>
                        window.onload = function() {
                            window.print();
                            window.onafterprint = function() {
                                window.close();
                            }
                        }
                    <\/script>
                </body>
            </html>
        `);
        printWindow.document.close();
    });
});

</script>

</body>
</html>
