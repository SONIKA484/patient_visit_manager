<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

if (!isset($_POST['patient_id'])) {
    die("Patient ID Missing");
}

$patient_id = $_POST['patient_id'];

// SQL logic strictly adhering to Task rules
$sql = "SELECT
            p.*,
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age,
            CONCAT(TIMESTAMPDIFF(YEAR, p.dob, CURDATE()), ' Years ', TIMESTAMPDIFF(MONTH, p.dob, CURDATE()) % 12, ' Months') AS full_age,
            COUNT(v.visit_id) AS total_visits,
            MAX(v.visit_date) AS last_visit,
            MAX(v.follow_up_due) AS next_followup,
            DATEDIFF(CURDATE(), MAX(v.visit_date)) AS days_since_last_visit,
            CASE
                WHEN MAX(v.follow_up_due) IS NULL THEN 'No Visits'
                WHEN MAX(v.follow_up_due) < CURDATE() THEN 'Overdue'
                ELSE 'Upcoming'
            END AS followup_status
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        WHERE p.patient_id = ?
        GROUP BY p.patient_id";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $patient_id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="list.php">Patients</a></li>
            <li class="breadcrumb-item active">View Profile</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4 h-100">
                <div class="mb-3">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['name']); ?>&background=random&size=128" class="rounded-circle shadow-sm" alt="Patient">
                </div>
                <h3 class="fw-bold"><?php echo $row['name']; ?></h3>
                <p class="text-muted mb-3"><i class="bi bi-phone me-1"></i> <?php echo $row['phone']; ?></p>
                <hr>
                <div class="text-start">
                    <label class="text-uppercase small text-muted fw-bold">Address</label>
                    <p><?php echo $row['address']; ?></p>
                    <label class="text-uppercase small text-muted fw-bold">Date of Birth</label>
                    <p><?php echo $row['dob']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="p-3 bg-white border rounded shadow-sm text-center">
                        <small class="text-muted d-block">Age</small>
                        <span class="h5 fw-bold"><?php echo $row['age']; ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-3 bg-white border rounded shadow-sm text-center">
                        <small class="text-muted d-block">Total Visits</small>
                        <span class="h5 fw-bold text-primary"><?php echo $row['total_visits']; ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-3 bg-white border rounded shadow-sm text-center">
                        <small class="text-muted d-block">Follow-up</small>
                        <?php 
                            $badgeClass = ($row['followup_status'] == 'Overdue') ? 'bg-danger' : 'bg-success';
                            if($row['followup_status'] == 'No Visits') $badgeClass = 'bg-secondary';
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>"><?php echo $row['followup_status']; ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-3 bg-white border rounded shadow-sm text-center">
                        <small class="text-muted d-block">Days Since Visit</small>
                        <span class="h5 fw-bold"><?php echo $row['days_since_last_visit'] ?? '0'; ?></span>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Medical Summary</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                            <tr>
                                <th class="ps-4 text-muted small" style="width: 35%">Patient ID</th>
                                <td class="fw-semibold">#<?php echo $row['patient_id']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4 text-muted small">Full Age (Years + Months)</th>
                                <td><?php echo $row['full_age']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4 text-muted small">Last Visit Date</th>
                                <td class="text-primary fw-bold"><?php echo $row['last_visit'] ?: 'No records'; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4 text-muted small">Next Follow-Up Due</th>
                                <td class="text-danger fw-bold"><?php echo $row['next_followup'] ?: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4 text-muted small">Registration Date</th>
                                <td><?php echo $row['join_date']; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <a href="list.php" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
                <div class="d-flex gap-2">
    <form action="edit.php" method="POST" class="d-inline">
        <input type="hidden" name="patient_id" value="<?php echo $row['patient_id']; ?>">
        <button type="submit" class="btn btn-primary px-4 rounded-pill">
            <i class="bi bi-pencil-square me-1"></i> Edit Profile
        </button>
    </form>

    <a href="delete.php?id=<?php echo $row['patient_id']; ?>" 
       class="btn btn-outline-danger px-4 rounded-pill"
       onclick="return confirm('Are you sure you want to delete this patient profile? All associated visit records will be permanently removed. This action cannot be undone.')">
        <i class="bi bi-trash me-1"></i> Delete Profile
    </a>
</div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>