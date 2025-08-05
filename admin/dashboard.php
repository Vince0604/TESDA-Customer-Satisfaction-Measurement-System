<?php
session_start();

// 🔐 Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../admin/login.php");
    exit();
}

// 🚫 Prevent caching
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include('../includes/db.php');

function buildWhereClause($office, $month, $year) {
    $conditions = [];
    if ($office !== '') $conditions[] = "office = '" . $GLOBALS['conn']->real_escape_string($office) . "'";
    if ($month !== '' && $month !== 'all') $conditions[] = "MONTH(date) = " . intval($month);
    if ($year !== '' && $year !== 'all') $conditions[] = "YEAR(date) = " . intval($year);
    return !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
}

if (isset($_GET['ajax']) && $_GET['ajax'] === 'global') {
    $office = $_GET['office'] ?? '';
    $month = $_GET['month'] ?? 'all';
    $year = $_GET['year'] ?? 'all';
    $where_clause = buildWhereClause($office, $month, $year);

    $results = $conn->query("SELECT * FROM feedback_responses $where_clause");

    // Initialize counters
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
        'sqd6' => 'SQD 6', 'sqd7' => 'SQD 7', 'sqd8' => 'SQD 8'
    ];
    $sqd_summary = [];
    foreach ($sqd_labels as $label) {
        $sqd_summary[$label] = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0, 'N/A' => 0];
    }

    while ($row = $results->fetch_assoc()) {
        $g = ucfirst(strtolower($row['gender']));
        $gender[in_array($g, ['Male', 'Female']) ? $g : 'Did not specify']++;

        $age = (int)$row['age'];
        if ($age <= 0) $age_groups['Did not specify']++;
        elseif ($age <= 19) $age_groups['19 or lower']++;
        elseif ($age <= 34) $age_groups['20-34']++;
        elseif ($age <= 49) $age_groups['35-49']++;
        elseif ($age <= 64) $age_groups['50-64']++;
        else $age_groups['65 or higher']++;

        $ct = ucfirst(strtolower(trim($row['client_type'])));
        $client_types[array_key_exists($ct, $client_types) ? $ct : 'Did not specify']++;

        $stype = strtolower($row['service_type']);
        $matched = false;
        foreach ($services as $k => $_) {
            if (stripos($stype, strtolower($k)) !== false) {
                $services[$k]++;
                $matched = true;
                break;
            }
        }
        if (!$matched) $services['Others']++;

        $nature_field = trim($row['transaction_nature'] ?? '');
        $nature_values = $nature_field === '' ? ['Inquiry'] : array_map('trim', explode(',', $nature_field));
        foreach ($nature_values as $nature) {
            if ($nature === '') continue;
            if (!isset($natures[$nature])) $natures[$nature] = 0;
            $natures[$nature]++;
        }

        $sqd = json_decode($row['sqd'], true);
        foreach ($sqd_labels as $key => $label_sqd) {
            $score = (is_array($sqd) && isset($sqd[$key])) ? (int)$sqd[$key] : 0;
            $sqd_summary[$label_sqd][($score >= 1 && $score <= 5) ? $score : 'N/A']++;
        }
    }

    echo json_encode([
        'gender' => $gender,
        'age_groups' => $age_groups,
        'client_types' => $client_types,
        'services' => $services,
        'natures' => $natures,
        'sqd_summary' => $sqd_summary
    ]);
    exit();
}

// ✅ Customer Count (Daily, Weekly, Monthly)
if (isset($_GET['ajax']) && $_GET['ajax'] === 'count') {
    $office = $_GET['office'] ?? '';
    $month = $_GET['month'] ?? 'all';
    $year = $_GET['year'] ?? 'all';
    $period = $_GET['period'] ?? 'monthly';
    $where_clause = buildWhereClause($office, $month, $year);

    $results = $conn->query("SELECT date FROM feedback_responses $where_clause");

    $time_counts = [];
    $now = new DateTime();

    if ($period === 'daily') {
        // Last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $day = clone $now;
            $day->modify("-$i days");
            $label = $day->format('M d');
            $time_counts[$label] = 0;
        }
    } elseif ($period === 'weekly') {
        // Last 7 weeks
        for ($i = 6; $i >= 0; $i--) {
            $week = clone $now;
            $week->modify("-$i weeks");
            $label = 'Week ' . $week->format('W');
            $time_counts[$label] = 0;
        }
    } else {
        // Monthly - Last 6 months
        for ($i = 5; $i >= 0; $i--) {
            $month_dt = clone $now;
            $month_dt->modify("-$i months");
            $label = $month_dt->format('M Y');
            $time_counts[$label] = 0;
        }
    }

    while ($row = $results->fetch_assoc()) {
        $date_val = new DateTime($row['date']);
        if ($period === 'daily') {
            $label = $date_val->format('M d');
        } elseif ($period === 'weekly') {
            $label = 'Week ' . $date_val->format('W');
        } else {
            $label = $date_val->format('M Y');
        }
        if (isset($time_counts[$label])) {
            $time_counts[$label]++;
        }
    }

    echo json_encode(['time_counts' => $time_counts]);
    exit();
}


$offices = $conn->query("SELECT DISTINCT office FROM feedback_responses ORDER BY office ASC");
$years = $conn->query("SELECT DISTINCT YEAR(date) as yr FROM feedback_responses ORDER BY yr DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body { display: flex; min-height: 100vh; background-color: #f8f9fa; }
    .content { flex-grow: 1; padding: 20px; }
    .filter-bar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        background-color: #fff;
        transition: box-shadow 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    .card-header {
        font-weight: 700;
        background: transparent;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.1rem;
        color: #333;
    }
    .card-header i {
        margin-right: 6px;
        font-size: 1.3rem;
    }
    .card-body {
        min-height: 300px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 10px !important;    }
    .card-body canvas {
        width: 100% !important;
        max-height: 280px;
    }
    .sqd-card .card-body {
        height: auto;
    }
    .filter-btn {
        padding: 6px 14px;
        border-radius: 6px;
        border: 1px solid #ccc;
        cursor: pointer;
        user-select: none;
        font-weight: 600;
        background-color: #fff;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .filter-btn:hover {
        background-color: #e7e7e7;
    }
    .filter-btn.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    .no-data-text {
      text-align: center;
      font-style: italic;
      color: #6c757d;
      padding: 40px 0;
      font-size: 1.2rem;
    }
</style>
</head>
<body>
<?php include('sidebar.php'); ?>

<div class="content">
    <h2 class="mb-3">📊 TESDA Customer Satisfaction Dashboard</h2>
    <div class="filter-bar">
        <select id="officeFilter" class="form-select" style="width:auto;">
            <option value="">All Offices</option>
            <?php while ($row = $offices->fetch_assoc()) {
                echo "<option value='".htmlspecialchars($row['office'])."'>".htmlspecialchars($row['office'])."</option>";
            } ?>
        </select>
        <select id="monthFilter" class="form-select" style="width:auto;">
            <option value="all">All Months</option>
            <?php for ($m=1; $m<=12; $m++) echo "<option value='$m'>".date('F', mktime(0,0,0,$m,1))."</option>"; ?>
        </select>
        <select id="yearFilter" class="form-select" style="width:auto;">
            <option value="all">All Years</option>
            <?php while ($row = $years->fetch_assoc()) {
                echo "<option value='".$row['yr']."'>".$row['yr']."</option>";
            } ?>
        </select>
        <button id="resetBtn" class="btn btn-secondary">Reset</button>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col">
            <div class="card p-3">
                <div class="card-header">
                    <span><i class="bi bi-calendar3 text-primary"></i>Customer Count Summary</span>
                    <div>
                        <button class="filter-btn active" data-period="monthly">Monthly</button>
                        <button class="filter-btn" data-period="weekly">Weekly</button>
                        <button class="filter-btn" data-period="daily">Daily</button>
                    </div>
                </div>
                <div class="card-body"><canvas id="timeChart"></canvas></div>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <div class="card-header"><i class="bi bi-gender-ambiguous text-success"></i> Gender Distribution</div>
                <div class="card-body" id="genderChartContainer"><canvas id="genderChart"></canvas></div>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <div class="card-header"><i class="bi bi-bar-chart-line text-info"></i> Age Group Distribution</div>
                <div class="card-body" id="ageChartContainer"><canvas id="ageChart"></canvas></div>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <div class="card-header"><i class="bi bi-person-lines-fill text-warning"></i> Citizen Type Distribution</div>
                <div class="card-body" id="clientChartContainer"><canvas id="clientChart"></canvas></div>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <div class="card-header"><i class="bi bi-ui-checks text-purple"></i> Type of Transactions</div>
                <div class="card-body" id="serviceChartContainer"><canvas id="serviceChart"></canvas></div>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <div class="card-header"><i class="bi bi-exclamation-circle text-danger"></i> Nature of Transactions</div>
                <div class="card-body" id="natureChartContainer"><canvas id="natureChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 sqd-card">
            <div class="card p-4">
                <div class="card-header"><i class="bi bi-star-half text-primary"></i> SQD Summary Ratings</div>
                <div class="card-body" id="sqdChartContainer"><canvas id="sqdChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script>
const ctxTime = document.getElementById('timeChart');
const ctxGender = document.getElementById('genderChart');
const ctxAge = document.getElementById('ageChart');
const ctxClient = document.getElementById('clientChart');
const ctxService = document.getElementById('serviceChart');
const ctxNature = document.getElementById('natureChart');
const ctxSQD = document.getElementById('sqdChart');
let charts = {};

function clearChart(chart, containerId) {
    if (chart) {
        chart.destroy();
        charts[containerId] = null;
    }
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = '<div class="no-data-text">No data available</div>';
    }
}

function renderCustomerCount(data){
    if(charts.time) charts.time.destroy();
    const labels = Object.keys(data.time_counts);
    const values = Object.values(data.time_counts);
    charts.time = new Chart(ctxTime,{
        type:'line',
        data:{ 
            labels: labels, 
            datasets:[{ 
                label:'Responses', 
                data: values, 
                borderColor:'#0d6efd', 
                tension:0.4, 
                fill:true 
            }] 
        },
        options: {
            plugins: {
                title: { display: true, text: 'Monthly Customer Count' },
                tooltip: { callbacks: { label: ctx => ctx.parsed.y+' Responses' }},
                legend: { display: true }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision:0 } }
            }
        }
    });
}

function renderGlobalCharts(data){
    Object.values(charts).forEach(c => {
        if(c && c !== charts.time) c.destroy();
    });

    // Gender Distribution
    const totalGender = Object.values(data.gender).reduce((a,b)=>a+b,0);
    const genderContainer = document.getElementById('genderChartContainer');
    if(totalGender > 0){
        genderContainer.innerHTML = '<canvas id="genderChart"></canvas>';
        charts.gender = new Chart(document.getElementById('genderChart'),{
            type:'doughnut',
            data:{
                labels:Object.keys(data.gender),
                datasets:[{
                    data:Object.values(data.gender),
                    backgroundColor:['#0d6efd','#198754','#6c757d']
                }]
            },
            options: {
                plugins: {
                    title: { display: true, text: 'Gender Distribution' },
                    legend: { position: 'bottom' }
                }
            }
        });
    } else {
        genderContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.gender = null;
    }

    // Age Group Distribution
    const totalAge = Object.values(data.age_groups).reduce((a,b)=>a+b,0);
    const ageContainer = document.getElementById('ageChartContainer');
    if(totalAge > 0){
        ageContainer.innerHTML = '<canvas id="ageChart"></canvas>';
        charts.age = new Chart(document.getElementById('ageChart'),{
            type:'bar',
            data:{
                labels:Object.keys(data.age_groups),
                datasets:[{data:Object.values(data.age_groups),backgroundColor:'#0dcaf0'}]
            },
            options:{
                plugins: {
                    title: { display: true, text: 'Age Group Distribution' },
                    legend: { display: false }
                },
                scales: { y: { beginAtZero: true } }
            }
        });
    } else {
        ageContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.age = null;
    }

    // Citizen Type Distribution
    const totalClient = Object.values(data.client_types).reduce((a,b)=>a+b,0);
    const clientContainer = document.getElementById('clientChartContainer');
    if(totalClient > 0){
        clientContainer.innerHTML = '<canvas id="clientChart"></canvas>';
        charts.client = new Chart(document.getElementById('clientChart'),{
            type:'pie',
            data:{
                labels:Object.keys(data.client_types),
                datasets:[{
                    data:Object.values(data.client_types),
                    backgroundColor:['#0d6efd','#ffc107','#dc3545','#adb5bd']
                }]
            },
            options: {
                plugins: {
                    title: { display: true, text: 'Citizen Type Distribution' },
                    legend: { position: 'bottom' }
                }
            }
        });
    } else {
        clientContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.client = null;
    }

    // Type of Transactions
    const totalService = Object.values(data.services).reduce((a,b)=>a+b,0);
    const serviceContainer = document.getElementById('serviceChartContainer');
    if(totalService > 0){
        serviceContainer.innerHTML = '<canvas id="serviceChart"></canvas>';
        charts.service = new Chart(document.getElementById('serviceChart'),{
            type:'bar',
            data:{
                labels:Object.keys(data.services),
                datasets:[{data:Object.values(data.services),backgroundColor:'#6610f2'}]
            },
            options:{
                indexAxis:'y',
                plugins: {
                    title: { display: true, text: 'Type of Transactions' },
                    legend: { display: false }
                },
                scales: { x: { beginAtZero: true } }
            }
        });
    } else {
        serviceContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.service = null;
    }

    // Nature of Transactions
    const totalNature = Object.values(data.natures).reduce((a,b)=>a+b,0);
    const natureContainer = document.getElementById('natureChartContainer');
    if(totalNature > 0){
        natureContainer.innerHTML = '<canvas id="natureChart"></canvas>';
        charts.nature = new Chart(document.getElementById('natureChart'),{
            type:'doughnut',
            data:{
                labels:Object.keys(data.natures),
                datasets:[{
                    data:Object.values(data.natures),
                    backgroundColor:['#20c997','#dc3545']
                }]
            },
            options: {
                plugins: {
                    title: { display: true, text: 'Nature of Transactions' },
                    legend: { position: 'bottom' }
                }
            }
        });
    } else {
        natureContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.nature = null;
    }

    // SQD Summary Ratings
    const sqdLabels = Object.keys(data.sqd_summary);
    const totalSQD = sqdLabels.reduce((sum, label) => {
        return sum + Object.values(data.sqd_summary[label]).reduce((a,b)=>a+b,0);
    }, 0);
    const sqdContainer = document.getElementById('sqdChartContainer');
    if(totalSQD > 0){
        sqdContainer.innerHTML = '<canvas id="sqdChart"></canvas>';
        const sqdColors = {5:'#44ce1b',4:'#bbdb44',3:'#f7e379',2:'#f2a134',1:'#e51f1f','N/A':'#adb5bd'};
        const sqdDatasets = ['N/A',1,2,3,4,5].map(score => ({
            label: score.toString(),
            backgroundColor: sqdColors[score],
            data: sqdLabels.map(l => data.sqd_summary[l][score])
        }));
        charts.sqd = new Chart(document.getElementById('sqdChart'),{
            type:'bar',
            data:{
                labels:sqdLabels,
                datasets:sqdDatasets
            },
            options:{
                plugins: {
                    title: { display: true, text: 'SQD Summary Ratings' },
                    legend: { position: 'bottom' }
                },
                scales:{ x:{stacked:true}, y:{stacked:true, beginAtZero:true} }
            }
        });
    } else {
        sqdContainer.innerHTML = '<div class="no-data-text">No data available</div>';
        charts.sqd = null;
    }
}

async function loadCustomerCount(){
    const office = document.getElementById('officeFilter').value;
    const month = document.getElementById('monthFilter').value;
    const year = document.getElementById('yearFilter').value;
    const periodBtn = document.querySelector('.filter-btn.active');
    const period = periodBtn ? periodBtn.dataset.period : 'monthly';
    const res = await fetch(`dashboard.php?ajax=count&office=${office}&month=${month}&year=${year}&period=${period}`);
    const data = await res.json();
    renderCustomerCount(data);
}

async function loadGlobalCharts(){
    const office = document.getElementById('officeFilter').value;
    const month = document.getElementById('monthFilter').value;
    const year = document.getElementById('yearFilter').value;
    const res = await fetch(`dashboard.php?ajax=global&office=${office}&month=${month}&year=${year}`);
    const data = await res.json();
    renderGlobalCharts(data);
}

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        loadCustomerCount();
    });
});

['officeFilter', 'monthFilter', 'yearFilter'].forEach(id => {
    document.getElementById(id).addEventListener('change', () => {
        if (!document.querySelector('.filter-btn.active')) {
            document.querySelector('[data-period="monthly"]').classList.add('active');
        }
        loadCustomerCount();
        loadGlobalCharts();
    });
});

document.getElementById('resetBtn').addEventListener('click', () => {
    document.getElementById('officeFilter').value = '';
    document.getElementById('monthFilter').value = 'all';
    document.getElementById('yearFilter').value = 'all';
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('[data-period="monthly"]').classList.add('active');
    loadCustomerCount();
    loadGlobalCharts();
});

// Initial load
loadCustomerCount();
loadGlobalCharts();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
