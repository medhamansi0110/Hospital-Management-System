<?php
include 'config.php';

session_start();

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

class PatientDashboard {
    public $conn;
    public $patientId;
    public $patientData;

    public function __construct($dbConnection, $patient_id) {
        $this->conn = $dbConnection;
        $this->patientId = $patient_id;
    }

    public function fetchPatientDetails() {
        $sql = "SELECT * FROM patient_details WHERE patient_id = $this->patientId";
        $result = $this->conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $this->patientData = $result->fetch_assoc();
        } else {
            die("Patient not found.");
        }
    }

    public function getPatientName() {
        return htmlspecialchars($this->patientData['patient_name']); 
    }

    public function showDashboard() {
        ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }

        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1rem 0;
        }
        .card {
            transition: transform 0.3s;
            margin: 10px;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .row {
            justify-content: center;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-light bg-dark">
        <a class="navbar-brand text-white ms-2">PATIENT DASHBOARD</a>
    </nav>

    <main class="container mt-5">
        <h1 class="text-center">Welcome, <?= $this->getPatientName() ?></h1>
        <p class="text-center text-muted">Your Health Matters to Us!</p>

        <div class="row text-center mt-4">
            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4>Book Appointment</h4>
                        <p>Schedule your next visit with a doctor.</p>
                        <a href="book_appointment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4>Update Profile</h4>
                        <p>Keep your information up-to-date.</p>
                        <a href="update_patient_profile.php" class="btn btn-warning">Update</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4>View Doctor List</h4>
                        <p>Find and learn about our doctors.</p>
                        <a href="view_doctors.php" class="btn btn-success" style="background-color: #064247; border-color: #064247;">View Doctors</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="patient_logout.php" class="btn btn-danger">Logout</a>
        </div>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Hospital Management. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
    }
}

$dashboard = new PatientDashboard($conn, $patient_id);
$dashboard->fetchPatientDetails();
$dashboard->showDashboard();
?>
