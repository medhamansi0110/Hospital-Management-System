<?php
class Patient {

    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function getPatientDetails($patient_id) {
        $stmt = $this->db->prepare("SELECT * FROM patient_details WHERE patient_id = ?");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function registerPatient($name, $age, $email, $address, $history, $password, $gender) {
        $stmt = $this->db->prepare(
            "INSERT INTO patient_details (patient_name, patient_gender, patient_age, patient_email, patient_address, medical_history, patient_password)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssissss", $name, $gender, $age, $email, $address, $history, $password);
        return $stmt->execute();
    }

    public function updatePatientProfile($patient_id, $name, $age, $email, $address, $history, $password = null, $gender = null) {
        
        if ($password) {
            $query = "UPDATE patient_details 
                      SET patient_name = ?, patient_gender = ?, patient_age = ?, patient_email = ?, 
                          patient_address = ?, medical_history = ?, patient_password = ?
                      WHERE patient_id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("ssissssi", $name, $gender, $age, $email, $address, $history, $password, $patient_id);
        } else {
            $query = "UPDATE patient_details 
                      SET patient_name = ?, patient_gender = ?, patient_age = ?, patient_email = ?, 
                          patient_address = ?, medical_history = ?
                      WHERE patient_id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("ssisssi", $name, $gender, $age, $email, $address, $history, $patient_id);
        }

        return $stmt->execute();
    }

    public function loginPatient($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM patient_details WHERE patient_email = ? AND patient_password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function deletePatient($patient_id) {
        $stmt = $this->db->prepare("DELETE FROM patient_details WHERE patient_id = ?");
        $stmt->bind_param("i", $patient_id);
        return $stmt->execute();
    }

    public function getAllPatients() {
        $query = "SELECT * FROM patient_details";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
