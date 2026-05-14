<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();
}

include '../config/db.php';
include '../includes/header.php';

$sql = "SELECT

            p.name,

            v.visit_date,

            v.follow_up_due,

            DATEDIFF(
                v.follow_up_due,
                CURDATE()
            ) AS days_remaining,

            CASE

                WHEN v.follow_up_due < CURDATE()

                THEN 'Overdue'

                WHEN v.follow_up_due BETWEEN CURDATE()
                AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)

                THEN 'Upcoming'

                ELSE 'Later'

            END AS followup_type

        FROM visits v

        INNER JOIN patients p
        ON v.patient_id = p.patient_id

        ORDER BY v.follow_up_due ASC";

$result = mysqli_query($conn, $sql);

?>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Bootstrap Icons -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.sidebar{
    width:250px;
    min-height:100vh;
    background:#111827;
}

.sidebar .nav-link{
    color:white;
    padding:12px;
    border-radius:10px;
}

.sidebar .nav-link:hover{
    background:#2563eb;
}

.active-link{
    background:#2563eb;
}

.card{
    border-radius:20px;
}

.table td{
    vertical-align:middle;
}

.report-card{
    border-radius:20px;
    color:white;
    padding:20px;
}

</style>

<div class="d-flex">

    <!-- Sidebar -->

    <div class="sidebar p-3 text-white">

        <h4 class="mb-4">

            <i class="bi bi-heart-pulse-fill"></i>
            Healthcare

        </h4>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">

                <a href="../index.php"
                   class="nav-link text-white">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="../patients/list.php"
                   class="nav-link text-white">

                    <i class="bi bi-people"></i>
                    Patients

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="../visits/list.php"
                   class="nav-link text-white">

                    <i class="bi bi-calendar-check"></i>
                    Visits

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="#"
                   class="nav-link active-link">

                    <i class="bi bi-file-earmark-medical"></i>
                    Reports

                </a>

            </li>

            <li class="nav-item">

                <a href="../logout.php"
                   class="nav-link text-danger">

                    <i class="bi bi-box-arrow-right"></i>
                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- Main Content -->

    <div class="content flex-grow-1 p-4">

        <!-- Header -->

        <div class="mb-4">

            <h2>

                <i class="bi bi-clipboard2-pulse"></i>
                Follow-Up Report

            </h2>

        </div>

        <!-- Report Cards -->

        <div class="row mb-4">

            <div class="col-md-4">

                <div class="report-card bg-danger shadow">

                    <h5>Overdue</h5>

                    <p>
                        Missed follow-up patients
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="report-card bg-warning shadow text-dark">

                    <h5>Upcoming</h5>

                    <p>
                        Follow-ups within 7 days
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="report-card bg-secondary shadow">

                    <h5>Later</h5>

                    <p>
                        Future scheduled follow-ups
                    </p>

                </div>

            </div>

        </div>

        <!-- Table Card -->

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Patient Name</th>
                                <th>Visit Date</th>
                                <th>Follow-Up Due</th>
                                <th>Days Remaining</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?php echo $row['name']; ?>

                                    </strong>

                                </td>

                                <td>

                                    <?php echo $row['visit_date']; ?>

                                </td>

                                <td>

                                    <?php echo $row['follow_up_due']; ?>

                                </td>

                                <td>

                                    <?php echo $row['days_remaining']; ?>

                                </td>

                                <td>

                                    <?php

                                    if ($row['followup_type'] == 'Overdue') {

                                        echo "<span class='badge bg-danger px-3 py-2'>
                                                Overdue
                                              </span>";

                                    } elseif ($row['followup_type'] == 'Upcoming') {

                                        echo "<span class='badge bg-warning text-dark px-3 py-2'>
                                                Upcoming
                                              </span>";

                                    } else {

                                        echo "<span class='badge bg-secondary px-3 py-2'>
                                                Later
                                              </span>";
                                    }

                                    ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

include '../includes/footer.php';

?>