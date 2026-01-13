<?php
class Patients {
    public $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function getPatientsByDoctor($doctor_id) {
        $query = "SELECT * FROM patient_details WHERE doctor_id = $doctor_id";
        $result = $this->db->query($query);
        if ($result && $result->num_rows > 0) {
            return $result;
        }
        return null;
    }

    public function getPatientDetails($patient_id) {
        $query = "SELECT * FROM patient_details WHERE patient_id = $patient_id";
        $result = $this->db->query($query);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
?>
