<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';
include '../includes/header.php';

// SQL Master Query
// 1. Join patients and visits
// 2. Count total visits per patient
// 3. Find the latest visit date
// 4. Calculate current age
$sql = "SELECT 
            p.patient_id,
            p.name, 
            p.dob,
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) as age,
            COUNT(v.visit_id) as total_visits,
            MAX(v.visit_date) as last_visit_date
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        GROUP BY p.patient_id
        ORDER BY last_visit_date DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Executive Patient Summary</h2>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Patient ID</th>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th class="text-center">Total Visits</th>
                            <th>Last Visit Date</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4 text-muted small">#PAT-<?php echo str_pad($row['patient_id'], 3, "0", STR_PAD_LEFT); ?></td>
                            <td><span class="fw-bold text-primary"><?php echo $row['name']; ?></span></td>
                            <td><?php echo $row['age']; ?> Years</td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-info text-dark">
                                    <?php echo $row['total_visits']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $row['last_visit_date'] ? date('d M Y', strtotime($row['last_visit_date'])) : '<span class="text-danger small">No visits yet</span>'; ?>
                            </td>
                            <td class="text-center pe-4">
                                <a href="../patients/view.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-light border">
                                    <i class="bi bi-eye"></i>
                                </a>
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