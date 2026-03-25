<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['student_name'];
    $email = $_POST['email'];
    $roll = $_POST['roll_no'];
    $class = $_POST['class'];
    
    $sql = "INSERT INTO students (Student_name, Email, roll_no, Class) 
            VALUES ('$name', '$email', '$roll', '$class')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "✅ Student registered successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
}

// Classes list
$classes = ['Nursery', 'KG', '1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th', '9th', '10th'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Fazal Public Model School</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts for better typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1a3e6f;
            --primary-light: #2a4e8f;
            --primary-dark: #0a2a4a;
            --secondary: #28a745;
            --accent: #ffd700;
            --accent-light: #ffe44d;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --border-radius: 16px;
            --box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        
        /* Sidebar Styles */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(195deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 5px 0 20px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        
        .sidebar::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,215,0,0.05);
            border-radius: 50%;
        }
        
        .school-brand {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 1;
        }
        
        .brand-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 4px solid var(--accent);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .brand-logo i {
            font-size: 50px;
            color: var(--primary);
        }
        
        .school-brand h4 {
            color: var(--accent);
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 20px;
        }
        
        .school-brand p {
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            margin-bottom: 10px;
        }
        
        .estd-badge {
            background: rgba(255,215,0,0.15);
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 14px 25px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: var(--transition);
            position: relative;
            z-index: 1;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: var(--primary-dark);
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
        }
        
        .sidebar .nav-link i {
            margin-right: 12px;
            width: 22px;
            font-size: 1.2rem;
        }
        
        /* Main Content */
        .main-content {
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Page Header */
        .page-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--primary);
        }
        
        .page-header h2 {
            margin: 0;
            font-weight: 600;
            color: var(--primary);
            font-size: 28px;
        }
        
        .page-header p {
            margin: 5px 0 0;
            color: var(--gray);
            font-size: 15px;
        }
        
        .header-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            box-shadow: 0 5px 15px rgba(26,62,111,0.2);
        }
        
        .header-badge i {
            margin-right: 8px;
            color: var(--accent);
        }
        
        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        
        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            display: flex;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.03);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: white;
            font-size: 24px;
        }
        
        .stat-icon i {
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
        }
        
        .stat-content h4 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
        }
        
        .stat-content p {
            margin: 5px 0 0;
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 35px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }
        
        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--secondary));
        }
        
        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-header h3 {
            color: var(--primary);
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: var(--gray);
            font-size: 15px;
        }
        
        .form-header i {
            color: var(--accent);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e9ecef;
            transition: var(--transition);
        }
        
        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26,62,111,0.1);
        }
        
        .input-group-text {
            background: white;
            border: none;
            color: var(--primary);
            font-size: 1.1rem;
            padding: 0 15px;
        }
        
        .form-control, .form-select {
            border: none;
            padding: 14px 15px;
            font-size: 15px;
            font-weight: 400;
            color: var(--dark);
            background: white;
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            outline: none;
        }
        
        .form-control::placeholder {
            color: #adb5bd;
            font-weight: 300;
        }
        
        .row.gap-3 {
            --bs-gutter-y: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            padding: 16px 30px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 12px;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(26,62,111,0.3);
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26,62,111,0.4);
        }
        
        .btn-primary i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, #34ce57 100%);
            border: none;
            padding: 14px 25px;
            font-weight: 500;
            border-radius: 10px;
            transition: var(--transition);
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }
        
        .alert {
            border-radius: 12px;
            padding: 15px 20px;
            border: none;
            font-weight: 500;
            margin-bottom: 25px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        /* Quick actions */
        .quick-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .quick-actions .btn {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 500;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            .main-content {
                padding: 20px;
            }
            .stats-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
           <!-- sidebar.php -->
            <?php include 'sidebar.php'; ?>

            
            <!-- Main Content -->
           <div class="col-lg-10 col-md-9 col-sm-8 col-12 main-content">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <h2><i class="fas fa-user-plus me-3" style="color: var(--primary);"></i>Add New Student</h2>
                        <p class="mb-0"><i class="fas fa-home me-2"></i>Dashboard / <span style="color: var(--primary); font-weight: 500;">Student Registration</span></p>
                    </div>
                    <div class="header-badge">
                        <i class="fas fa-calendar-alt me-2"></i> <?php echo date('l, d M Y'); ?>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h4><?php
                                $count = $conn->query("SELECT COUNT(*) as total FROM students");
                                echo $count->fetch_assoc()['total'];
                            ?></h4>
                            <p>Total Students</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-content">
                            <h4>12</h4>
                            <p>Total Classes</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%);">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="stat-content">
                            <h4>Rs <?php
                                $fee_total = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_submissions");
                                echo number_format($fee_total->fetch_assoc()['total']);
                            ?></h4>
                            <p>Total Collection</p>
                        </div>
                    </div>
                </div>
                
                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-header">
                        <h3><i class="fas fa-graduation-cap me-2"></i>Student Registration Form</h3>
                        <p>Fill in the student details below to register</p>
                    </div>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user me-2" style="color: var(--primary);"></i>Full Name
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user-graduate"></i>
                                        </span>
                                        <input type="text" name="student_name" class="form-control" 
                                               placeholder="Enter student's full name" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-envelope me-2" style="color: var(--primary);"></i>Email Address
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control" 
                                               placeholder="student@example.com" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-hashtag me-2" style="color: var(--primary);"></i>Roll Number
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-id-card"></i>
                                        </span>
                                        <input type="text" name="roll_no" class="form-control" 
                                               placeholder="e.g., 101" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-book me-2" style="color: var(--primary);"></i>Class
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-graduation-cap"></i>
                                        </span>
                                        <select name="class" class="form-select" required>
                                            <option value="" disabled selected>Select Class</option>
                                            <?php foreach($classes as $c): ?>
                                                <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-5">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Register Student
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <div class="quick-actions">
                        <a href="students_list.php" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>View All Students
                        </a>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>