<?php
require_once "config.php";   
require_once "patient_class.php";  
session_start();

$patient_id = $_SESSION['patient_id'] ?? null;

if (!$patient_id) {
    die("No patient logged in!");
}

$patientObj = new Patient($conn);
$patient = $patientObj->getPatientDetails($patient_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $age      = $_POST['age'] ?? '';
    $email    = $_POST['email'] ?? '';
    $address  = $_POST['address'] ?? '';
    $history  = $_POST['history'] ?? '';
    $gender   = $_POST['gender'] ?? '';
    $password = !empty($_POST['password']) ? $_POST['password'] : null;

    $updated = $patientObj->updatePatientProfile(
        $patient_id,
        $name,
        $age,
        $email,
        $address,
        $history,
        $password,
        $gender
    );

    if ($updated) {
        echo "<div style='color:green;text-align:center;'>Profile updated successfully!</div>";
        $patient = $patientObj->getPatientDetails($patient_id);
    } else {
        echo "<div style='color:red;text-align:center;'>Error updating profile.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4">Update Profile</h2>
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo htmlspecialchars($patient['patient_name'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Age:</label>
                <input type="number" name="age" class="form-control"
                       value="<?php echo htmlspecialchars($patient['patient_age'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo htmlspecialchars($patient['patient_email'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address:</label>
                <input type="text" name="address" class="form-control"
                       value="<?php echo htmlspecialchars($patient['patient_address'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Medical History:</label>
                <textarea name="history" class="form-control"><?php echo htmlspecialchars($patient['medical_history'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gender:</label>
                <select name="gender" class="form-control">
                    <option value="Male" <?php echo (isset($patient['gender']) && $patient['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo (isset($patient['gender']) && $patient['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo (isset($patient['gender']) && $patient['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password (Optional):</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
