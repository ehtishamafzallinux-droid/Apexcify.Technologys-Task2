<?php
session_start();
include 'db_connect.php';

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // 🔴🔴🔴 PEHLE ADMIN CHECK KARO 🔴🔴🔴
    $admin_sql = "SELECT * FROM admins WHERE username = '$username' AND password = '$password'";
    $admin_result = $conn->query($admin_sql);
    
    if($admin_result->num_rows > 0) {
        // ✅ ADMIN MIL GAYA
        $admin = $admin_result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['user_type'] = 'admin';
        header("Location: dashboard.php");
        exit();
    }
    
    // 🔴🔴🔴 AGAR ADMIN NAHI TO STUDENT CHECK KARO 🔴🔴🔴
    $student_sql = "SELECT * FROM students WHERE username = '$username' AND is_active = 1";
    $student_result = $conn->query($student_sql);
    
    if($student_result->num_rows > 0) {
        $student = $student_result->fetch_assoc();
        if(password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['Student_name'];
            $_SESSION['student_class'] = $student['Class'];
            $_SESSION['student_roll'] = $student['roll_no'];
            $_SESSION['user_type'] = 'student';
            header("Location: student_dashboard.php");
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fazal Public Model School</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #1a3e6f 0%, #0a2a4a 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
        margin: 0;
    }
    
    .container {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .row {
        width: 100%;
        display: flex;
        justify-content: center;
        margin: 0;
    }
    
    .col-md-6 {
        display: flex;
        justify-content: center;
        flex: 0 0 auto;
        width: 100%;
        max-width: 450px;
    }
    
    .login-card {
        border: none;
        border-radius: 25px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        overflow: hidden;
        width: 100%;
        max-width: 450px;
        animation: slideUp 0.5s ease;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .login-header {
        background: white;
        padding: 35px 30px 25px;
        text-align: center;
    }
    
    .brand-logo {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, #1a3e6f 0%, #0a2a4a 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border: 4px solid #ffd700;
        padding: 10px;
    }
    
    .brand-logo img {
        width: 65px;
        height: 65px;
        object-fit: contain;
    }
    
    .school-name {
        color: #1a3e6f;
        font-weight: 800;
        font-size: 26px;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    
    .school-tagline {
        color: #ffd700;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }
    
    .school-address {
        color: #6c757d;
        font-size: 12px;
        margin-bottom: 12px;
    }
    
    .since-badge {
        background: #1a3e6f;
        color: white;
        padding: 4px 18px;
        border-radius: 30px;
        font-size: 12px;
        display: inline-block;
    }
    
    .login-body {
        padding: 35px;
        background: #f8f9fa;
    }
    
    .form-control {
        border-radius: 30px;
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #1a3e6f;
        box-shadow: none;
    }
    
    .btn-login {
        background: linear-gradient(135deg, #1a3e6f 0%, #0a2a4a 100%);
        color: white;
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 30px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s;
        margin-top: 15px;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(26,62,111,0.4);
    }
    
    .alert {
        border-radius: 20px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .demo-info {
        background: #e8f0fe;
        border-radius: 15px;
        padding: 15px;
        margin-top: 20px;
        font-size: 13px;
    }
    
    .demo-info strong {
        color: #1a3e6f;
    }
    
    .pk-flag {
        background: linear-gradient(90deg, #01411C 0%, #01411C 33%, white 33%, white 100%);
        padding: 2px 12px;
        border-radius: 20px;
        color: black;
        font-weight: 600;
        font-size: 11px;
        display: inline-block;
    }
    
    .footer-text {
        font-size: 11px;
        color: #adb5bd;
        text-align: center;
        margin-top: 20px;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card login-card">
                    <div class="login-header">
                        <div class="brand-logo">
                            <img src="mylogo.png" alt="Fazal Public">
                        </div>
                        <h2 class="school-name">FAZAL PUBLIC</h2>
                        <div class="school-tagline">MODEL SCHOOL</div>
                        <p class="school-address">
                            <i class="fas fa-map-marker-alt me-1" style="color: #ffd700;"></i>
                            PAJIAN RAIWIND LAHORE
                        </p>
                        <span class="since-badge">
                            <i class="fas fa-crown me-1"></i> Since 2002
                        </span>
                    </div>
                    
                    <div class="login-body">
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control border-start-0" 
                                           placeholder="Enter username (Admin or Roll No)" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control border-start-0" 
                                           placeholder="Enter password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </form>
                        
                        <div class="demo-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-user-tie me-1" style="color: #1a3e6f;"></i>
                                    <strong>Demo Admin</strong>
                                    <br>
                                    <small class="text-muted">admin / 123456</small>
                                </div>
                                <div>
                                    <i class="fas fa-user-graduate me-1" style="color: #28a745;"></i>
                                    <strong>Demo Student</strong>
                                    <br>
                                    <small class="text-muted">217 / 217</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="footer-text">
                            <span class="pk-flag">
                                <i class="fas fa-flag me-1"></i> Pakistani Rupee
                            </span>
                            <br>
                            <i class="fas fa-shield-alt me-1"></i> Secure Login • Role Auto-Detection
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>