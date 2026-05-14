<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';
include '../includes/header.php';

// SQL Query for Monthly Summary (Last 6 Months)
// Using LEFT JOIN to ensure months show up even if one count is zero
$sql = "SELECT 
            m.month_label,
            IFNULL(p_count.new_patients, 0) as new_patients,
            IFNULL(v_count.total_visits, 0) as total_visits
        FROM (
            SELECT DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL seq MONTH), '%M %Y') AS month_label,
                   MONTH(DATE_SUB(CURDATE(), INTERVAL seq MONTH)) as m_num,
                   YEAR(DATE_SUB(CURDATE(), INTERVAL seq MONTH)) as y_num
            FROM (SELECT 0 AS seq UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) AS sequences
        ) m
        LEFT JOIN (
            SELECT MONTH(join_date) as m, YEAR(join_date) as y, COUNT(*) as new_patients 
            FROM patients GROUP BY y, m
        ) p_count ON m.m_num = p_count.m AND m.y_num = p_count.y
        LEFT JOIN (
            SELECT MONTH(visit_date) as m, YEAR(visit_date) as y, COUNT(*) as total_visits 
            FROM visits GROUP BY y, m
        ) v_count ON m.m_num = v_count.m AND m.y_num = v_count.y
        ORDER BY m.y_num DESC, m.m_num DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Monthly Activity Report</h2>
        <a href="charts.php" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-bar-chart-line me-1"></i> View Charts
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th class="ps-4">Month & Year</th>
                            <th class="text-center">New Registrations</th>
                            <th class="text-center">Total Consultations</th>
                            <th class="text-center">Growth Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $row['month_label']; ?></td>
                            <td class="text-center"><?php echo $row['new_patients']; ?></td>
                            <td class="text-center"><?php echo $row['total_visits']; ?></td>
                            <td class="text-center">
                                <?php if($row['total_visits'] > 5): ?>
                                    <span class="badge bg-success-subtle text-success">High Activity</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted">Normal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>