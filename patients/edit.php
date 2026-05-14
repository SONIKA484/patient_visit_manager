<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
include '../includes/header.php';

// POST-la irundhu ID varudha nu check pannuvom
if (!isset($_POST['patient_id'])) {
    header("Location: list.php");
    exit();
}

$patient_id = $_POST['patient_id'];

// 1. Existing data-a fetch panna Bind Params use pannuvom
$fetch_sql = "SELECT * FROM patients WHERE patient_id = ?";
$stmt = mysqli_prepare($conn, $fetch_sql);
mysqli_stmt_bind_param($stmt, "i", $patient_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);

// 2. Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_patient'])) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Update-kum Bind Params thaan use panna porom (Very Safe)
    $update_sql = "UPDATE patients SET name = ?, dob = ?, phone = ?, address = ? WHERE patient_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "ssssi", $name, $dob, $phone, $address, $patient_id);

    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Patient updated successfully!'); window.location.href='list.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Patient Profile</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="edit.php">
                        <input type="hidden" name="patient_id" value="<?php echo $patient['patient_id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $patient['name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?php echo $patient['dob']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo $patient['phone']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Address</label>
                            <textarea name="address" class="form-control" rows="3" required><?php echo $patient['address']; ?></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="update_patient" class="btn btn-primary rounded-pill py-2">Update Changes</button>
                            <a href="list.php" class="btn btn-outline-secondary rounded-pill py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>