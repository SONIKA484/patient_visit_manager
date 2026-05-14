<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// SQL Query using Task 006 Rules
// 1. DATEDIFF for days since visit [cite: 101, 114]
// 2. CASE for Overdue vs Upcoming logic [cite: 102, 103, 118]
$sql = "SELECT 
            v.*, 
            p.name AS patient_name,
            DATEDIFF(CURDATE(), v.visit_date) AS days_since_visit,
            CASE 
                WHEN v.follow_up_due < CURDATE() THEN 'Overdue'
                WHEN v.follow_up_due >= CURDATE() THEN 'Upcoming'
            END AS visit_status
        FROM visits v
        JOIN patients p ON v.patient_id = p.patient_id
        ORDER BY v.visit_date DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Visit Records</h2>
        <a href="add.php" class="btn btn-dark rounded-pill px-4">
            <i class="bi bi-calendar-plus me-1"></i> Add Visit
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Patient Name</th>
                            <th>Visit Date</th>
                            <th>Days Since Visit</th>
                            <th>Follow-up Due</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Fees</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary"><?php echo $row['patient_name']; ?></td>
                            <td><?php echo $row['visit_date']; ?></td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo $row['days_since_visit']; ?> Days ago
                                </span>
                            </td>
                            <td class="fw-semibold text-secondary"><?php echo $row['follow_up_due']; ?></td>
                            <td>
                                <?php if($row['visit_status'] == 'Overdue'): ?>
                                    <span class="badge bg-danger-subtle text-danger px-3">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Overdue
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success px-3">
                                        <i class="bi bi-check-circle me-1"></i> Upcoming
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="small text-muted">Cons: $<?php echo number_format($row['consultation_fee'], 2); ?></div>
                                <div class="small text-muted">Lab: $<?php echo number_format($row['lab_fee'], 2); ?></div>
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