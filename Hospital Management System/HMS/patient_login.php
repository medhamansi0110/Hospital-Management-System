<?php 
include 'config.php'; 
include 'header.php'; 
session_start();  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {      
    $patient_name = trim($_POST['patient_name']);     
    $password = trim($_POST['password']);      

    if (!empty($patient_name) && !empty($password)) {              
        $sql = "SELECT * FROM patient_details WHERE patient_name = '$patient_name'";        
        $result = $conn->query($sql);          

        if ($result && $result->num_rows > 0) {
            $patient = $result->fetch_assoc();

            if ($password === $patient['patient_password']) {
                $_SESSION['patient_id'] = $patient['patient_id'];
                $_SESSION['patient_name'] = $patient['patient_name'];
                header("Location: patient_dashboard.php");
                exit;             
            } else {                 
                $error = "Invalid password.";             
            }         
        } else {             
            $error = "Patient not found.";         
        }     
    } else {         
        $error = "Patient Name and Password cannot be empty.";     
    } 
} 
?>  

<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     
    <title>PATIENT LOGIN</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">     
    <style>         
        body { background-color: #f8f9fa; }          
        .login-container { max-width: 500px; margin: 50px auto; padding: 40px; background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #4a90e2; margin-bottom: 20px; }         
        .btn-primary { background-color: #4a90e2; border-color: #4a90e2; }     
    </style> 
</head> 
<body>       
    <div class="login-container">             
        <h2>PATIENT LOGIN</h2>             
        <?php if (isset($error)): ?>                 
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>             
        <?php endif; ?>             

        <form method="POST">                 
            <div class="mb-3">                     
                <label for="patient_name" class="form-label">Patient Name</label>                     
                <input type="text" name="patient_name" id="patient_name" class="form-control" required>                 
            </div>                 
            <div class="mb-3">                     
                <label for="password" class="form-label">Password</label>                     
                <input type="password" name="password" id="password" class="form-control" required>                 
            </div>                 
            <button type="submit" class="btn btn-primary w-100">Login</button>             
        </form>  

        <div class="text-center mt-3">
            <p>Don’t have an account? <a href="patient_signup.php" class="text-primary">Sign Up</a></p>
        </div>
    </div>          
</body> 
</html>
