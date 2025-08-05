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
$offices = $conn->query("SELECT DISTINCT office FROM feedback_responses ORDER BY office ASC");
$selected_office = $_GET['office'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

  <title>Feedback Records</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
  <!-- DataTables Buttons -->
  <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet" />
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      display: grid;
      grid-template-columns: 250px 1fr;
      height: 100vh;
      margin: 0;
      font-family: "Segoe UI", sans-serif;
      overflow: hidden;
      background-color: #f8f9fa;
    }
    #sidebar {
      background-color: #212529;
      color: #fff;
      display: flex;
      flex-direction: column;
      padding: 1rem;
      height: 100vh;
      position: sticky;
      top: 0;
    }
    #sidebar a {
      color: #adb5bd;
      padding: 0.75rem 1rem;
      border-radius: 0.375rem;
      text-decoration: none;
      transition: 0.2s;
    }
    #sidebar a.active,
    #sidebar a:hover {
      background-color: #343a40;
      color: #fff;
    }
    .content {
      padding: 1.5rem;
      overflow-y: auto;
    }

    /* Toolbar */
    #toolbar {
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: 0.5rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      padding: 1rem;
      margin-bottom: 1rem;
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    /* Search Box */
    .search-box {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .search-box input {
      width: 220px;
      transition: 0.3s;
    }
    .search-box input:focus {
      width: 280px;
      box-shadow: 0 0 6px rgba(13,110,253,0.3);
    }

    .btn-toggle.active {
      background-color: #0d6efd !important;
      color: #fff !important;
    }

    /* Export Button Area */
    #exportButtons {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 0.8rem;
    }

    .dt-button {
      font-size: 0.8rem;
      padding: 0.35rem 0.7rem;
      border-radius: 6px;
      border: none;
      background-color: #198754;
      color: #fff !important;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: 0.2s;
    }

    .dt-button:hover {
      background-color: #157347;
    }

    .table th,
    .table td {
      font-size: 0.85rem;
      vertical-align: middle;
      white-space: nowrap;
    }
    .table thead th {
      background-color: #f1f3f5;
    }

    .vertical-labels th {
      writing-mode: vertical-rl;
      transform: rotate(180deg);
      text-align: center;
      font-size: 0.7rem;
      padding: 6px 4px;
    }

    .card {
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    @media (max-width: 768px) {
      body {
        grid-template-columns: 1fr;
      }
      #sidebar {
        display: none;
      }
      .search-box input {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="content">
  <h2 class="mb-4 fw-bold">📋 Monitoring Report of Customer Feedback Form Results</h2>

  <!-- Toolbar -->
  <div id="toolbar">
    <!-- Left: Office Filter -->
    <div class="d-flex gap-2 flex-wrap align-items-center">
      <label for="office" class="fw-semibold mb-0">Office:</label>
      <form method="GET" class="d-flex gap-2">
        <select name="office" id="office" class="form-select" onchange="this.form.submit()">
          <option value="">All Offices</option>
          <?php while ($row = $offices->fetch_assoc()): ?>
            <option value="<?= $row['office'] ?>" <?= $selected_office === $row['office'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($row['office']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </form>
    </div>

    <!-- Right: Search and Actions -->
    <div class="d-flex gap-3 align-items-center flex-wrap">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="customSearch" class="form-control" placeholder="Search...">
      </div>
      <div>
        <button id="toggleSelectMode" class="btn btn-outline-primary btn-toggle">
          <i class="bi bi-check2-square"></i> Select
        </button>
        <button id="deleteSelected" class="btn btn-danger d-none">
          <i class="bi bi-trash"></i> Delete Selected
        </button>
      </div>
    </div>
  </div>

  <p id="lastUpdated" class="text-muted small">Last updated: --</p>

  <!-- Export Buttons -->
  <div id="exportButtons"></div>

  <!-- Table -->
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table id="feedbackTable" class="table table-bordered table-hover text-center align-middle w-100">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAll" class="form-check-input d-none" /></th>
              <th>Control No.</th>
              <th>Date</th>
              <th>Name</th>
              <th>Gender</th>
              <th>Nature of Transaction</th>
              <th>Client Type</th>
              <th>Service Type</th>
              <th>Office Visited</th>
              <th colspan="3">Citizen’s Charter</th>
              <th colspan="9">SQD Ratings</th>
              <th>Suggestions</th>
              <th>Email</th>
              <th>TESDA Employee</th>
              <th>Action</th>
            </tr>
            <tr class="vertical-labels">
              <th></th>
              <th colspan="4"></th>
              <th></th>
              <th colspan="2"></th>
              <th></th>
              <th>CC1</th>
              <th>CC2</th>
              <th>CC3</th>
              <th>SQD0</th>
              <th>SQD1</th>
              <th>SQD2</th>
              <th>SQD3</th>
              <th>SQD4</th>
              <th>SQD5</th>
              <th>SQD6</th>
              <th>SQD7</th>
              <th>SQD8</th>
              <th colspan="4"></th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let table;
let selectMode = false;
let lastTimestamp = '';

$(document).ready(function () {
  // ✅ Initialize DataTable with Excel Export Only
  table = $('#feedbackTable').DataTable({
    ajax: {
      url: 'fetch_feedback.php<?= $selected_office ? '?office=' . urlencode($selected_office) : '' ?>',
      dataSrc: ''
    },
    columns: [
      {
        data: 'id',
        orderable: false,
        searchable: false,
        render: function (data) {
          return `<input type="checkbox" class="form-check-input row-select d-none" value="${data}" />`;
        }
      },
      { data: 'control_no' },
      { data: 'date' },
      { data: 'name' },
      { data: 'gender' },
      { data: 'transaction_nature' },
      { data: 'client_type' },
      { data: 'service_type' },
      { data: 'office' },
      { data: 'cc1' },
      { data: 'cc2' },
      { data: 'cc3' },
      { data: 'sqd0' },
      { data: 'sqd1' },
      { data: 'sqd2' },
      { data: 'sqd3' },
      { data: 'sqd4' },
      { data: 'sqd5' },
      { data: 'sqd6' },
      { data: 'sqd7' },
      { data: 'sqd8' },
      { data: 'suggestions' },
      { data: 'email' },
      { data: 'tesda_employee' },
      {
        data: 'id',
        orderable: false,
        searchable: false,
        render: function (data) {
          return `<a href="view_feedback.php?id=${data}" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i></a>`;
        }
      }
    ],
    pageLength: 10,
    order: [[2, 'desc']],
    responsive: true,
    dom: 'Brt<"d-flex justify-content-between mt-3"ip>',
    buttons: [
      {
        extend: 'excelHtml5',
        className: 'btn btn-success',
        text: '<i class="bi bi-file-earmark-excel"></i> Excel'
      }
    ]
  });

  // ✅ Move Export Button to #exportButtons div
  table.buttons().container().appendTo('#exportButtons');

  // ✅ Custom Search
  $('#customSearch').on('keyup', function () {
    table.search(this.value).draw();
  });

  // ✅ Select mode toggle
  $('#toggleSelectMode').on('click', function () {
    selectMode = !selectMode;
    $(this).toggleClass('active');
    $(this).html(selectMode ? '<i class="bi bi-x-circle"></i> Cancel' : '<i class="bi bi-check2-square"></i> Select');

    if (selectMode) {
      $('.row-select').removeClass('d-none');
      $('#selectAll').removeClass('d-none');
    } else {
      $('.row-select').prop('checked', false).addClass('d-none');
      $('#selectAll').prop('checked', false).addClass('d-none');
      $('#deleteSelected').addClass('d-none');
    }
  });

  $('#feedbackTable tbody').on('change', '.row-select', toggleDeleteButton);
  $('#selectAll').on('change', function () {
    $('.row-select').prop('checked', $(this).is(':checked'));
    toggleDeleteButton();
  });

  // ✅ Delete Selected
  $('#deleteSelected').on('click', function () {
    const selectedIds = $('.row-select:checked').map(function () {
      return $(this).val();
    }).get();

    if (selectedIds.length === 0) return;

    Swal.fire({
      title: 'Delete Selected?',
      html: `You are about to delete <b>${selectedIds.length}</b> record(s).`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#d33'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: 'delete_feedback.php',
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({ mode: 'selected', ids: selectedIds }),
          success: res => {
            Swal.fire('Deleted!', 'Selected records were successfully deleted.', 'success');
            table.ajax.reload();
            $('#deleteSelected').addClass('d-none');
            $('#selectAll').prop('checked', false);
          },
          error: () => Swal.fire('Error', 'Failed to delete records.', 'error')
        });
      }
    });
  });

  fetchAndUpdateTimestamp();
  setInterval(checkForNewData, 5000);
});

function toggleDeleteButton() {
  const anyChecked = $('.row-select:checked').length > 0;
  $('#deleteSelected').toggleClass('d-none', !anyChecked);
}

function fetchAndUpdateTimestamp() {
  $.get('get_last_updated.php<?= $selected_office ? '?office=' . urlencode($selected_office) : '' ?>', function (timestamp) {
    lastTimestamp = timestamp;
    $('#lastUpdated').text('Last updated: ' + new Date().toLocaleTimeString());
  });
}

function checkForNewData() {
  $.get('get_last_updated.php<?= $selected_office ? '?office=' . urlencode($selected_office) : '' ?>', function (timestamp) {
    if (timestamp !== lastTimestamp) {
      lastTimestamp = timestamp;

      const oldIds = table.rows().data().pluck('id').toArray();
      table.ajax.reload(function () {
        const newIds = table.rows().data().pluck('id').toArray();
        const addedIds = newIds.filter(id => !oldIds.includes(id));

        if (addedIds.length > 0) {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'info',
            title: `${addedIds.length} new feedback entry added!`,
            showConfirmButton: false,
            timer: 3000
          });
        }
        $('#lastUpdated').text('Last updated: ' + new Date().toLocaleTimeString());
      }, false);
    }
  });
}


// Force reload if page is loaded from back/forward cache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      window.location.reload();
    }
  });
</script>
</body>
</html>
