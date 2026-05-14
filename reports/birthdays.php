<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';
include '../includes/header.php';

// SQL Logic for Birthdays
// 1. Next 30 days birthdays
// 2. Milestone ages (40, 50, 60) logic using TIMESTAMPDIFF
$sql = "SELECT *, 
        TIMESTAMPDIFF(YEAR, dob, CURDATE()) AS current_age,
        DATE_ADD(dob, INTERVAL TIMESTAMPDIFF(YEAR, dob, CURDATE()) + 1 YEAR) AS next_birthday
        FROM patients 
        WHERE 
        (MONTH(dob) = MONTH(CURDATE()) AND DAY(dob) >= DAY(CURDATE()))
        OR 
        (MONTH(dob) = MONTH(DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AND DAY(dob) <= DAY(DATE_ADD(CURDATE(), INTERVAL 30 DAY)))
        OR
        TIMESTAMPDIFF(YEAR, dob, CURDATE()) IN (39, 49, 59)
        ORDER BY MONTH(dob), DAY(dob)";

$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Birthday & Milestone Report</h2>
        <span class="badge bg-primary px-3 py-2">Next 30 Days</span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Patient Name</th>
                            <th>Date of Birth</th>
                            <th>Current Age</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $age = $row['current_age'];
                            $is_milestone = in_array($age, [39, 49, 59]);
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $row['name']; ?></td>
                            <td><?php echo $row['dob']; ?></td>
                            <td><?php echo $age; ?> Years</td>
                            <td>
                                <?php if($is_milestone): ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i> Turning <?php echo $age + 1; ?> soon!
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info">Upcoming B'day</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No birthdays in the next 30 days.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>