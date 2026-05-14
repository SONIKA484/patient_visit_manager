<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// Pagination settings [cite: 160]
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : "";

// Core SQL Logic - Calculations done ONLY in SQL [cite: 4, 67, 109]
$sql = "SELECT 
            p.*,
            TIMESTAMPDIFF(YEAR, dob, CURDATE()) AS age_years,
            CONCAT(
                TIMESTAMPDIFF(YEAR, dob, CURDATE()), ' Years ',
                TIMESTAMPDIFF(MONTH, dob, CURDATE()) % 12, ' Months'
            ) AS full_age,
            YEAR(join_date) AS join_year,
            MONTHNAME(join_date) AS join_month,
            DAY(join_date) AS join_day,
            COUNT(v.visit_id) AS total_visits
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        WHERE p.name LIKE ? OR p.phone LIKE ?
        GROUP BY p.patient_id
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql);
$search_param = "%$search%";
mysqli_stmt_bind_param($stmt, "ssii", $search_param, $search_param, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Total records for pagination logic
$count_sql = "SELECT COUNT(*) AS total FROM patients WHERE name LIKE ? OR phone LIKE ?";
$c_stmt = mysqli_prepare($conn, $count_sql);
mysqli_stmt_bind_param($c_stmt, "ss", $search_param, $search_param);
mysqli_stmt_execute($c_stmt);
$count_row = mysqli_fetch_assoc(mysqli_stmt_get_result($c_stmt));
$total_pages = ceil($count_row['total'] / $limit);
?>

<style>
    body { background: #f8fafc; font-family: 'Inter', sans-serif; }
    .sidebar { width: 260px; min-height: 100vh; background: #0f172a; position: fixed; }
    .main-content { margin-left: 260px; width: calc(100% - 260px); }
    .nav-link { color: #94a3b8; padding: 12px 20px; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #2563eb; color: white; }
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .table thead { background: #f1f5f9; }
    .badge-visit { font-size: 0.8rem; padding: 5px 12px; }
</style>

<div class="d-flex">
    <div class="sidebar p-3">
        <div class="text-white mb-4 px-3 d-flex align-items-center">
            <i class="bi bi-shield-plus fs-3 me-2 text-primary"></i>
            <span class="fs-4 fw-bold">CarePlus</span>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="../index.php" class="nav-link"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="list.php" class="nav-link active"><i class="bi bi-people-fill me-2"></i> Patients</a></li>
            <li class="nav-item"><a href="../visits/list.php" class="nav-link text-white"><i class="bi bi-calendar2-check-fill me-2"></i> Visits</a></li>
            <li class="nav-item"><a href="../reports/summary.php" class="nav-link text-white"><i class="bi bi-bar-chart-steps me-2"></i> Reports</a></li>
            <li class="nav-item mt-5"><a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Patient Registry</h2>
                <p class="text-muted small mb-0">Manage and track patient health records</p>
            </div>
            <a href="add.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> New Patient
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-10">
                        <div class="input-group border rounded-pill px-3 py-1">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-0 bg-transparent shadow-none" 
                                   placeholder="Search by patient name or phone number..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Patient Details</th>
                                <th>Age (SQL Calc)</th>
                                <th>Joined On</th>
                                <th>Activity</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-primary"><?php echo $row['name']; ?></div>
                                            <div class="text-muted small"><i class="bi bi-telephone me-1"></i><?php echo $row['phone']; ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?php echo $row['age_years']; ?> Yrs</div>
                                            <div class="text-muted x-small" style="font-size: 0.75rem;"><?php echo $row['full_age']; ?></div>
                                        </td>
                                        <td>
                                            <div class="small"><?php echo $row['join_month'] . " " . $row['join_day']; ?></div>
                                            <div class="badge bg-light text-dark border fw-normal"><?php echo $row['join_year']; ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-visit <?php echo $row['total_visits'] > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'; ?>">
                                                <i class="bi bi-hospital me-1"></i> <?php echo $row['total_visits']; ?> Visits
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <form action="view.php" method="POST">
                                                <input type="hidden" name="patient_id" value="<?php echo $row['patient_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    View Profile
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                        <p class="text-muted">No patient records found.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php if($total_pages > 1): ?>
            <div class="card-footer bg-white border-0 py-3">
                <nav>
                    <ul class="pagination pagination-sm justify-content-center mb-0">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                <a class="page-link rounded-circle mx-1" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>