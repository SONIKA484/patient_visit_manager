<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config/db.php';
include 'includes/header.php';

// Dashboard Stats logic (SQL only)
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM patients) as total_p,
    (SELECT COUNT(*) FROM visits WHERE visit_date = CURDATE()) as today_v,
    (SELECT COUNT(*) FROM visits WHERE follow_up_due = CURDATE()) as followup_v,
    (SELECT COUNT(*) FROM visits WHERE follow_up_due < CURDATE()) as overdue_v";

$res = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($res);
?>

<style>
    body, html {
        height: 100%;
        margin: 0;
        overflow-x: hidden;
    }
    .main-wrapper {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }
    #sidebar-wrapper {
        width: 260px;
        background: #212529; 
        min-height: 100vh;
        position: sticky;
        top: 0;
        left: 0;
    }
    .sidebar-heading {
        padding: 2rem 1.5rem;
        font-size: 1.5rem;
        font-weight: bold;
        border-bottom: 1px solid #343a40;
    }
    .nav-link {
        color: #adb5bd;
        padding: 12px 20px;
        display: block;
        text-decoration: none;
    }
    .nav-link.active {
        background: #0d6efd;
        color: white !important;
    }
    #content-wrapper {
        flex: 1;
        background-color: #f8f9fa;
    }
</style>

<div class="main-wrapper">
    <nav id="sidebar-wrapper">
        <div class="sidebar-heading text-white">Manager</div>
        <div class="list-group list-group-flush mt-3">
            <a href="index.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="patients/list.php" class="nav-link"><i class="bi bi-people me-2"></i> Patients</a>
            <a href="visits/list.php" class="nav-link"><i class="bi bi-calendar-check me-2"></i> Visits</a>
            <a href="reports/summary.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Reports</a>
            <div class="mt-5 px-3">
                <a href="logout.php" class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div id="content-wrapper">
        <div class="container-fluid p-4">
            <h2 class="mb-4 fw-bold">Healthcare Dashboard Overview</h2>

            <div class="row g-3 mb-5">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <small class="text-muted fw-bold text-uppercase">Total Patients</small>
                        <h1 class="fw-bold mt-2 mb-0"><?php echo $stats['total_p'] ?? 0; ?></h1>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <small class="text-success fw-bold text-uppercase">Today's Visits</small>
                        <h1 class="fw-bold text-success mt-2 mb-0"><?php echo $stats['today_v'] ?? 0; ?></h1>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <small class="text-warning fw-bold text-uppercase">Follow-ups Due</small>
                        <h1 class="fw-bold text-warning mt-2 mb-0"><?php echo $stats['followup_v'] ?? 0; ?></h1>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100 border-start border-danger border-4">
                        <small class="text-danger fw-bold text-uppercase">Overdue</small>
                        <h1 class="fw-bold text-danger mt-2 mb-0"><?php echo $stats['overdue_v'] ?? 0; ?></h1>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <div class="bg-primary-subtle p-3 rounded mb-3" style="width: fit-content;">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                        </div>
                        <h4 class="fw-bold">Patients</h4>
                        <p class="text-muted small">Manage registration, age tracking, and patient history.</p>
                        <div class="mt-auto">
                            <a href="patients/list.php" class="btn btn-outline-primary w-100 mb-2">View All Patients</a>
                            <a href="patients/add.php" class="btn btn-primary w-100">+ Register New</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <div class="bg-success-subtle p-3 rounded mb-3" style="width: fit-content;">
                            <i class="bi bi-calendar-check-fill text-success fs-3"></i>
                        </div>
                        <h4 class="fw-bold">Visits</h4>
                        <p class="text-muted small">Record consultations and track auto-generated schedules.</p>
                        <div class="mt-auto">
                            <a href="visits/list.php" class="btn btn-outline-success w-100 mb-2">Recent Visits</a>
                            <a href="visits/add.php" class="btn btn-success w-100">+ New Consultation</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <div class="bg-dark-subtle p-3 rounded mb-3" style="width: fit-content;">
                            <i class="bi bi-graph-up-arrow text-dark fs-3"></i>
                        </div>
                        <h4 class="fw-bold">Analytics</h4>
                        <p class="text-muted small">SQL-powered monthly reports, birthdays, and charts.</p>
                        <div class="mt-auto">
                            <a href="reports/summary.php" class="btn btn-dark w-100 mb-2">Executive Summary</a>
                            <div class="dropdown">
                                <button class="btn btn-outline-dark w-100 dropdown-toggle" data-bs-toggle="dropdown">
                                    Detailed Reports
                                </button>
                                <ul class="dropdown-menu w-100 border-0 shadow">
                                    <li><a class="dropdown-item py-2" href="reports/charts.php"><i class="bi bi-bar-chart-line me-2"></i>Visual Analytics</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2" href="reports/birthdays.php">Birthday Report</a></li>
                                    <li><a class="dropdown-item py-2" href="reports/followups.php">Follow-up Report</a></li>
                                    <li><a class="dropdown-item py-2" href="reports/monthly.php">Monthly Report</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>