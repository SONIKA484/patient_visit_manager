<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// Form submit aagumpodhu
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_visit'])) {
    $patient_id = $_POST['patient_id'];
    $visit_date = $_POST['visit_date'];
    $consultation_fee = $_POST['consultation_fee'];
    $lab_fee = $_POST['lab_fee'];

    // SQL strictly adds 7 days to visit_date for follow_up_due
    $sql = "INSERT INTO visits (patient_id, visit_date, consultation_fee, lab_fee, follow_up_due) 
            VALUES (?, ?, ?, ?, DATE_ADD(?, INTERVAL 7 DAY))";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issds", $patient_id, $visit_date, $consultation_fee, $lab_fee, $visit_date);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Visit recorded successfully!'); window.location.href='list.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Patient list fetch panna (Dropdown-kaga)
$patients_sql = "SELECT patient_id, name FROM patients";
$patients_result = mysqli_query($conn, $patients_sql);
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-plus me-2"></i>Record New Visit</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Select Patient</label>
                            <select name="patient_id" class="form-select" required>
                                <option value="">-- Choose Patient --</option>
                                <?php while($p = mysqli_fetch_assoc($patients_result)) { ?>
                                    <option value="<?php echo $p['patient_id']; ?>"><?php echo $p['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Visit Date</label>
                            <input type="date" name="visit_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Consultation Fee ($)</label>
                                <input type="number" step="0.01" name="consultation_fee" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Lab Fee ($)</label>
                                <input type="number" step="0.01" name="lab_fee" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="alert alert-info py-2 small">
                            <i class="bi bi-info-circle me-1"></i> Follow-up will be automatically scheduled 7 days from the visit date.
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" name="add_visit" class="btn btn-dark rounded-pill py-2">Save Visit Record</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>