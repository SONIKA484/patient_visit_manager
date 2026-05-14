<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// SQL Query for Monthly Analytics (Last 6 Months)
$chart_sql = "SELECT 
                DATE_FORMAT(visit_date, '%M %Y') AS month_name, 
                COUNT(visit_id) AS visit_count 
              FROM visits 
              WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
              GROUP BY YEAR(visit_date), MONTH(visit_date)
              ORDER BY visit_date ASC";

$chart_result = mysqli_query($conn, $chart_sql);

$months = [];
$counts = [];

while ($row = mysqli_fetch_assoc($chart_result)) {
    $months[] = $row['month_name'];
    $counts[] = $row['visit_count'];
}

// If no data found, set default empty arrays so chart doesn't crash
if (empty($months)) {
    $months = [date('M Y')];
    $counts = [0];
}
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Healthcare Analytics</h2>
        <a href="summary.php" class="btn btn-outline-primary rounded-pill">View Summary</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-graph-up me-2 text-primary"></i>Patient Visits (Last 6 Months)</h5>
                <canvas id="visitsChart" style="max-height: 400px;"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4 mb-3 bg-primary text-white">
                <h6>Monthly Joiners</h6>
                <?php 
                $join_sql = "SELECT COUNT(*) as count FROM patients WHERE MONTH(join_date) = MONTH(CURDATE()) AND YEAR(join_date) = YEAR(CURDATE())";
                $join_res = mysqli_fetch_assoc(mysqli_query($conn, $join_sql));
                ?>
                <h2 class="fw-bold mb-0"><?php echo $join_res['count'] ?? 0; ?></h2>
                <small class="opacity-75">New patients this month</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('visitsChart').getContext('2d');
    
    // PHP arrays-a JS arrays-a mathuvom
    const labels = <?php echo json_encode($months); ?>;
    const data = <?php echo json_encode($counts); ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Number of Visits',
                data: data,
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>