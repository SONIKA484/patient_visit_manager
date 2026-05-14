<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// Patient ID fetch (POST or GET)
$patient_id = isset($_REQUEST['patient_id']) ? $_REQUEST['patient_id'] : null;

if (!$patient_id) {
    die("Patient ID Missing");
}

// SQL Logic strictly adhering to Task rules
// Using MIN(), MAX(), and DATEDIFF() inside SQL 
$sql = "SELECT 
            p.name, 
            p.patient_id,
            COUNT(v.visit_id) AS total_visits,
            MIN(v.visit_date) AS first_visit,
            MAX(v.visit_date) AS last_visit,
            DATEDIFF(MAX(v.visit_date), MIN(v.visit_date)) AS days_between_visits
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        WHERE p.patient_id = ?
        GROUP BY p.patient_id";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $patient_id);
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Individual visits fetch
$visits_sql = "SELECT * FROM visits WHERE patient_id = ? ORDER BY visit_date DESC";
$v_stmt = mysqli_prepare($conn, $visits_sql);
mysqli_stmt_bind_param($v_stmt, "i", $patient_id);
mysqli_stmt_execute($v_stmt);
$visits_result = mysqli_stmt_get_result($v_stmt);
?>

<div class="container py-4">
    <div class="card shadow-sm border-0 mb-4 bg-primary text-white">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-1"><?php echo $summary['name']; ?></h2>
                    <p class="mb-0 opacity-75">Patient ID: #<?php echo $summary['patient_id']; ?></p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="h4 fw-bold mb-0"><?php echo $summary['total_visits']; ?></div>
                    <small class="opacity-75">Total Visits Recorded</small>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white text-dark border-0 py-3">
            <div class="row text-center">
                <div class="col-4 border-end">
                    <small class="text-muted d-block text-uppercase">First Visit</small>
                    <span class="fw-bold"><?php echo $summary['first_visit'] ?: 'N/A'; ?></span>
                </div>
                <div class="col-4 border-end">
                    <small class="text-muted d-block text-uppercase">Last Visit</small>
                    <span class="fw-bold"><?php echo $summary['last_visit'] ?: 'N/A'; ?></span>
                </div>
                <div class="col-4">
                    <small class="text-muted d-block text-uppercase">Span (Days)</small>
                    <span class="fw-bold text-primary"><?php echo $summary['days_between_visits'] ?? '0'; ?> Days</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Visit History</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Visit Date</th>
                            <th>Consultation</th>
                            <th>Lab Fee</th>
                            <th>Next Follow-up</th>
                            <th class="text-end pe-4">Total Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($visits_result) > 0): ?>
                            <?php while($visit = mysqli_fetch_assoc($visits_result)): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?php echo $visit['visit_date']; ?></td>
                                <td>$<?php echo number_format($visit['consultation_fee'], 2); ?></td>
                                <td>$<?php echo number_format($visit['lab_fee'], 2); ?></td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">
                                        <i class="bi bi-calendar-event me-1"></i> <?php echo $visit['follow_up_due']; ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4 fw-bold text-dark">
                                    $<?php echo number_format($visit['consultation_fee'] + $visit['lab_fee'], 2); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No visits found for this patient.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="../patients/list.php" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Back to Patients
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>