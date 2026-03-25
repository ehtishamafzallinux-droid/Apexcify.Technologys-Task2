<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ============================================
// REAL-TIME STATISTICS - DYNAMIC DATA
// ============================================

// 1. Total Students
$student_count = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

// 2. Total Collection (All Time)
$total_collection = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_submissions")->fetch_assoc()['total'];

// 3. Today's Collection
$today = date('Y-m-d');
$today_collection = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_submissions WHERE payment_date = '$today'")->fetch_assoc()['total'];

// 4. This Month Collection
$month = date('m');
$year = date('Y');
$month_collection = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_submissions WHERE MONTH(payment_date) = '$month' AND YEAR(payment_date) = '$year'")->fetch_assoc()['total'];

// 5. Pending Fee Count (February 2026)
$pending_count = $conn->query("
    SELECT COUNT(*) as total FROM students s 
    WHERE NOT EXISTS (
        SELECT 1 FROM fee_submissions f 
        WHERE f.student_id = s.id 
        AND f.month = 'February' 
        AND f.year = 2026
    )
")->fetch_assoc()['total'];

// 6. Paid Fee Count (February 2026)
$paid_count = $conn->query("
    SELECT COUNT(DISTINCT student_id) as total FROM fee_submissions 
    WHERE month = 'February' AND year = 2026
")->fetch_assoc()['total'];

// 7. Total Fee Submissions
$submissions_count = $conn->query("SELECT COUNT(*) as total FROM fee_submissions")->fetch_assoc()['total'];

// 8. Today's Date
$current_date = date('l, d F Y');

// 9. Recent 5 Students
$recent_students = $conn->query("SELECT Student_name, Class, roll_no, created_at FROM students ORDER BY id DESC LIMIT 5");

// 10. Recent 5 Fee Submissions
$recent_fees = $conn->query("
    SELECT f.*, s.Student_name, s.Class 
    FROM fee_submissions f 
    JOIN students s ON f.student_id = s.id 
    ORDER BY f.created_at DESC LIMIT 5
");

// 11. Class-wise student distribution
$class_distribution = $conn->query("
    SELECT Class, COUNT(*) as count 
    FROM students 
    GROUP BY Class 
    ORDER BY Class
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fazal Public Model School</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Chart.js for graphs -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        :root {
            --primary: #1a3e6f;
            --primary-light: #2a4e8f;
            --primary-dark: #0a2a4a;
            --secondary: #28a745;
            --secondary-light: #34ce57;
            --accent: #ffd700;
            --accent-light: #ffe44d;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --border-radius: 20px;
            --card-radius: 16px;
            --box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            --box-shadow-hover: 0 15px 40px rgba(0,0,0,0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f0f2f5;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        
        /* ========== SIDEBAR STYLES ========== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(195deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 5px 0 30px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .sidebar::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(-20px, 20px) rotate(5deg); }
            66% { transform: translate(20px, -20px) rotate(-5deg); }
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
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: var(--transition);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(255,215,0,0.7); }
            70% { box-shadow: 0 0 0 15px rgba(255,215,0,0); }
            100% { box-shadow: 0 0 0 0 rgba(255,215,0,0); }
        }
        
        .brand-logo:hover {
            transform: scale(1.05) rotate(5deg);
        }
        
        .brand-logo i {
            font-size: 50px;
            color: var(--primary);
        }
        
        .school-brand h3 {
            color: white;
            font-weight: 800;
            margin-bottom: 5px;
            font-size: 24px;
            letter-spacing: 1px;
        }
        
        .school-brand h4 {
            color: var(--accent);
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 18px;
            letter-spacing: 2px;
        }
        
        .school-brand .location {
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            margin-bottom: 10px;
        }
        
        .school-brand .location i {
            color: var(--accent);
            margin-right: 5px;
        }
        
        .estd-badge {
            background: rgba(255,215,0,0.15);
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            backdrop-filter: blur(5px);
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
            font-size: 15px;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(8px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: var(--primary-dark);
            font-weight: 700;
            box-shadow: 0 5px 20px rgba(255,215,0,0.4);
        }
        
        .sidebar .nav-link i {
            margin-right: 12px;
            width: 24px;
            font-size: 1.2rem;
            text-align: center;
        }
        
        .admin-badge {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 15px 20px;
            margin: 20px 15px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            padding: 30px;
            min-height: 100vh;
            background: #f0f2f5;
        }
        
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: var(--border-radius);
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
            animation: slideInDown 0.6s ease;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .welcome-card h2 {
            font-weight: 800;
            font-size: 32px;
            margin-bottom: 10px;
            position: relative;
        }
        
        .welcome-card h2 i {
            color: var(--accent);
            margin-right: 10px;
        }
        
        .welcome-stats {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .welcome-stat-item {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(255,255,255,0.2);
            transition: var(--transition);
        }
        
        .welcome-stat-item:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }
        
        .welcome-stat-item i {
            color: var(--accent);
            margin-right: 8px;
        }
        
        /* Stats Cards Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        
        .stat-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
            animation-fill-mode: both;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, transparent 50%, rgba(26,62,111,0.02) 50%);
            border-radius: 0 0 0 100px;
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 10px 20px rgba(26,62,111,0.2);
        }
        
        .stat-icon i {
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
        }
        
        .stat-trend {
            background: rgba(40,167,69,0.1);
            color: var(--secondary);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .stat-trend i {
            margin-right: 5px;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-footer {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-light);
            font-size: 13px;
            color: var(--gray);
        }
        
        .stat-footer i {
            color: var(--primary);
            margin-right: 5px;
        }
        
        /* Chart Card */
        .chart-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease 0.5s both;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-header h5 {
            margin: 0;
            font-weight: 700;
            color: var(--primary);
        }
        
        .chart-header h5 i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* Quick Actions */
        .section-title {
            margin: 40px 0 25px;
        }
        
        .section-title h4 {
            font-weight: 700;
            color: var(--primary);
            position: relative;
            display: inline-block;
        }
        
        .section-title h4::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 3px;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .action-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            text-align: center;
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
            animation-fill-mode: both;
        }
        
        .action-card:nth-child(1) { animation-delay: 0.6s; }
        .action-card:nth-child(2) { animation-delay: 0.7s; }
        .action-card:nth-child(3) { animation-delay: 0.8s; }
        .action-card:nth-child(4) { animation-delay: 0.9s; }
        
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transition: var(--transition);
        }
        
        .action-card:hover::before {
            transform: scaleX(1);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(26,62,111,0.2);
            transition: var(--transition);
        }
        
        .action-card:hover .action-icon {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
        }
        
        .action-card h6 {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--primary);
        }
        
        .action-card p {
            color: var(--gray);
            font-size: 13px;
            margin: 0;
        }
        
        /* ========== CLASS MANAGEMENT SECTION ========== */
        .class-card {
            background: white;
            border-radius: var(--card-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        
        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }
        
        .class-card .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
            padding: 20px;
        }
        
        .class-card .card-header i {
            color: var(--accent);
        }
        
        .class-btn {
            display: block;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: var(--transition);
            border: 2px solid transparent;
        }
        
        .class-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(26,62,111,0.3);
            border-color: var(--accent);
            color: white;
        }
        
        .class-btn i {
            color: var(--accent);
            margin-right: 8px;
        }
        
        /* Recent Activity Grid */
        .activity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .activity-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            animation: fadeInUp 0.6s ease 1s both;
        }
        
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .activity-header h5 {
            margin: 0;
            font-weight: 700;
            color: var(--primary);
        }
        
        .activity-header h5 i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            padding: 5px 12px;
            border-radius: 50px;
            background: rgba(26,62,111,0.05);
            transition: var(--transition);
        }
        
        .view-all:hover {
            background: var(--primary);
            color: white;
        }
        
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item:hover {
            background: rgba(26,62,111,0.02);
            padding-left: 10px;
        }
        
        .activity-avatar {
            width: 45px;
            height: 45px;
            background: rgba(26,62,111,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary);
            font-size: 20px;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 3px;
        }
        
        .activity-meta {
            display: flex;
            gap: 15px;
            font-size: 12px;
            color: var(--gray);
        }
        
        .activity-meta i {
            margin-right: 3px;
            color: var(--accent);
        }
        
        .activity-amount {
            font-weight: 700;
            color: var(--secondary);
        }
        
        /* Footer */
        .footer {
            margin-top: 50px;
            padding: 25px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            animation: fadeInUp 0.6s ease 1.2s both;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer-logo img {
            max-width: 50px;
        }
        
        .footer-logo span {
            font-weight: 700;
            color: var(--primary);
        }
        
        .pk-flag {
            background: linear-gradient(90deg, #01411C 0%, #01411C 33%, white 33%, white 100%);
            padding: 5px 15px;
            border-radius: 50px;
            color: black;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .pk-flag i {
            color: #01411C;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            .main-content {
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .activity-grid {
                grid-template-columns: 1fr;
            }
            .welcome-card h2 {
                font-size: 24px;
            }
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- ========== SIDEBAR ========== -->
            <!-- ========== SIDEBAR ========== -->
<div class="col-lg-2 col-md-3 p-0 sidebar">
    <!-- SCHOOL BRANDING WITH LOGO -->
    <div class="school-brand">
        <!-- 🔴🔴🔴 LOGO YAHAN LAGAYA 🔴🔴🔴 -->
        <div class="brand-logo">
            <img src="mylogo.png" alt="Fazal Public Model School" style="width: 80px; height: 80px;">
        </div>
        <h3>FAZAL PUBLIC</h3>
        <h4>MODEL SCHOOL</h4>
        
        <!-- 🔴🔴🔴 LIVE LOCATION - CLICKABLE LINK 🔴🔴🔴 -->
        <p class="location">
            <i class="fas fa-map-marker-alt"></i> 
            <a href="https://www.google.com/maps/search/PAJIAN+RAIWIND+LAHORE" 
               target="_blank" 
               style="color: white; text-decoration: none; border-bottom: 1px dashed #ffd700;">
                PAJIAN RAIWIND LHR.
            </a>
        </p>
        
        <span class="estd-badge">
            <i class="fas fa-crown"></i> Since 2002
        </span>
    </div>
    
    <!-- ADMIN INFO -->
    <div class="admin-badge">
        <div class="d-flex align-items-center">
            <i class="fas fa-user-shield fa-2x me-3" style="color: #ffd700;"></i>
            <div>
                <small class="text-white-50">Logged in as</small>
                <p class="mb-0 fw-bold text-white"><?php echo $_SESSION['admin_username']; ?></p>
            </div>
        </div>
    </div>
    
    <!-- NAVIGATION MENU -->
    <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a class="nav-link" href="register.php">
            <i class="fas fa-user-plus"></i> Add Student
        </a>
        <a class="nav-link" href="students_list.php">
            <i class="fas fa-users"></i> All Students
        </a>
        <a class="nav-link" href="fee_structure.php">
            <i class="fas fa-rupee-sign"></i> Fee Structure
        </a>
        <a class="nav-link" href="submit_fee.php">
            <i class="fas fa-credit-card"></i> Submit Fee
        </a>
        <a class="nav-link" href="fee_report.php">
            <i class="fas fa-chart-bar"></i> Reports
        </a>
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<style>
/* Sidebar Styles */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(195deg, #1a3e6f 0%, #0a2a4a 100%);
    color: white;
    box-shadow: 5px 0 20px rgba(0,0,0,0.2);
    position: relative;
    overflow: hidden;
}

.school-brand {
    padding: 30px 15px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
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
    border: 4px solid #ffd700;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    overflow: hidden;
}

.brand-logo img {
    width: 80px;
    height: 80px;
    object-fit: contain;
}

.school-brand h3 {
    color: white;
    font-weight: 800;
    margin-bottom: 2px;
    font-size: 20px;
}

.school-brand h4 {
    color: #ffd700;
    font-weight: 700;
    margin-bottom: 8px;
    font-size: 16px;
}

.school-brand .location {
    margin: 10px 0;
}

.school-brand .location i {
    color: #ffd700;
    margin-right: 5px;
}

.school-brand .location a {
    color: white;
    text-decoration: none;
    border-bottom: 1px dashed #ffd700;
    font-size: 12px;
    transition: all 0.3s;
}

.school-brand .location a:hover {
    color: #ffd700;
}

.estd-badge {
    background: rgba(255,215,0,0.15);
    border: 1px solid #ffd700;
    color: #ffd700;
    padding: 4px 12px;
    border-radius: 30px;
    font-size: 11px;
    display: inline-block;
}

.admin-badge {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    margin: 15px;
    border-radius: 10px;
    backdrop-filter: blur(5px);
}

.admin-badge small {
    color: rgba(255,255,255,0.7);
    font-size: 11px;
}

.admin-badge p {
    color: white;
    font-size: 14px;
    font-weight: 600;
}

.nav-link {
    color: rgba(255,255,255,0.8);
    padding: 12px 20px;
    margin: 5px 15px;
    border-radius: 10px;
    transition: all 0.3s;
    font-size: 14px;
}

.nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}

.nav-link i {
    margin-right: 10px;
    width: 20px;
    color: #ffd700;
}

.nav-link.active {
    background: linear-gradient(135deg, #ffd700 0%, #ffe44d 100%);
    color: #1a3e6f;
    font-weight: 600;
}

.nav-link.active i {
    color: #1a3e6f;
}
</style>
            
            <!-- ========== MAIN CONTENT ========== -->
            <div class="col-lg-10 col-md-9 main-content">
                
                <!-- Welcome Card -->
                <div class="welcome-card" data-aos="fade-down">
                    <h2>
                        <i class="fas fa-hand-wave"></i> 
                        Welcome back, <?php echo $_SESSION['admin_username']; ?>!
                    </h2>
                    <p style="font-size: 16px; opacity: 0.9;">
                        <i class="fas fa-calendar-alt me-2" style="color: var(--accent);"></i> 
                        <?php echo $current_date; ?>
                    </p>
                    
                    <div class="welcome-stats">
                        <span class="welcome-stat-item">
                            <i class="fas fa-chart-line"></i> Today: Rs <?php echo number_format($today_collection); ?>
                        </span>
                        <span class="welcome-stat-item">
                            <i class="fas fa-clock"></i> Pending: <?php echo $pending_count; ?> students
                        </span>
                        <span class="welcome-stat-item">
                            <i class="fas fa-check-circle"></i> Paid: <?php echo $paid_count; ?> students
                        </span>
                    </div>
                </div>
                
                <!-- Statistics Grid -->
                <div class="stats-grid">
                    <!-- Total Students -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="stat-trend">
                                <i class="fas fa-arrow-up"></i> +<?php echo $student_count; ?>
                            </span>
                        </div>
                        <div class="stat-value"><?php echo $student_count; ?></div>
                        <div class="stat-label">Total Students</div>
                        <div class="stat-footer">
                            <i class="fas fa-calendar-check"></i> Registered in system
                        </div>
                    </div>
                    
                    <!-- Total Collection -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);">
                                <i class="fas fa-coins"></i>
                            </div>
                            <span class="stat-trend" style="color: #28a745;">
                                <i class="fas fa-wallet"></i> All Time
                            </span>
                        </div>
                        <div class="stat-value">Rs <?php echo number_format($total_collection); ?></div>
                        <div class="stat-label">Total Collection</div>
                        <div class="stat-footer">
                            <i class="fas fa-receipt"></i> <?php echo $submissions_count; ?> transactions
                        </div>
                    </div>
                    
                    <!-- Paid This Month -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <span class="stat-trend" style="color: #ffc107;">
                                <i class="fas fa-calendar"></i> Feb 2026
                            </span>
                        </div>
                        <div class="stat-value"><?php echo $paid_count; ?></div>
                        <div class="stat-label">Paid Students</div>
                        <div class="stat-footer">
                            <i class="fas fa-percent"></i> <?php echo $student_count > 0 ? round(($paid_count/$student_count)*100) : 0; ?>% of total
                        </div>
                    </div>
                    
                    <!-- Pending Fee -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span class="stat-trend" style="color: #dc3545;">
                                <i class="fas fa-exclamation-triangle"></i> Urgent
                            </span>
                        </div>
                        <div class="stat-value"><?php echo $pending_count; ?></div>
                        <div class="stat-label">Pending Fee</div>
                        <div class="stat-footer">
                            <i class="fas fa-rupee-sign"></i> Need attention
                        </div>
                    </div>
                </div>
                
                <!-- Chart Section -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h5><i class="fas fa-chart-bar"></i> Class-wise Student Distribution</h5>
                        <span class="badge" style="background: var(--primary); color: white; padding: 8px 15px;">
                            <i class="fas fa-users"></i> Total: <?php echo $student_count; ?>
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="studentChart"></canvas>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="section-title">
                    <h4><i class="fas fa-bolt me-2" style="color: var(--primary);"></i>Quick Actions</h4>
                </div>
                
                <div class="actions-grid">
                    <a href="register.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h6>Add Student</h6>
                        <p>Register new student in the system</p>
                    </a>
                    
                    <a href="students_list.php" class="action-card">
                        <div class="action-icon" style="background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);">
                            <i class="fas fa-users"></i>
                        </div>
                        <h6>View Students</h6>
                        <p>See all registered students</p>
                    </a>
                    
                    <a href="fee_structure.php" class="action-card">
                        <div class="action-icon" style="background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%);">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <h6>Fee Structure</h6>
                        <p>Class-wise fee details</p>
                    </a>
                    
                    <a href="fee_report.php" class="action-card">
                        <div class="action-icon" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h6>Reports</h6>
                        <p>Fee collection reports</p>
                    </a>
                </div>

                <!-- ========== CLASS MANAGEMENT SECTION ========== -->
                <div class="section-title">
                    <h4><i class="fas fa-chalkboard-teacher me-2" style="color: var(--primary);"></i>Class Management</h4>
                </div>
                
                <div class="row g-3 mb-5">
                    <?php
                    $classes = ['Playgroup', 'Nursery', 'Prep', 'Class 1', 'Class 2', 'Class 3', 'Class 4', 
                               'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10'];
                    
                    foreach($classes as $class):
                    ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <a href="class_view.php?class=<?php echo urlencode($class); ?>" class="class-btn">
                            <i class="fas fa-users me-2"></i><?php echo $class; ?>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Recent Activity Grid -->
                <div class="activity-grid">
                    <!-- Recent Students -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <h5><i class="fas fa-user-graduate"></i> Recently Added Students</h5>
                            <a href="students_list.php" class="view-all">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        
                        <ul class="activity-list">
                            <?php while($row = $recent_students->fetch_assoc()): ?>
                            <li class="activity-item">
                                <div class="activity-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title"><?php echo $row['Student_name']; ?></div>
                                    <div class="activity-meta">
                                        <span><i class="fas fa-hashtag"></i> <?php echo $row['roll_no']; ?></span>
                                        <span><i class="fas fa-book"></i> Class <?php echo $row['Class']; ?></span>
                                        <span><i class="fas fa-calendar"></i> <?php echo date('d M', strtotime($row['created_at'])); ?></span>
                                    </div>
                                </div>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    
                    <!-- Recent Fee Submissions -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <h5><i class="fas fa-credit-card"></i> Recent Fee Submissions</h5>
                            <a href="fee_report.php" class="view-all">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        
                        <ul class="activity-list">
                            <?php if($recent_fees->num_rows > 0): ?>
                                <?php while($row = $recent_fees->fetch_assoc()): ?>
                                <li class="activity-item">
                                    <div class="activity-avatar" style="background: rgba(40,167,69,0.1); color: var(--secondary);">
                                        <i class="fas fa-rupee-sign"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title"><?php echo $row['Student_name']; ?></div>
                                        <div class="activity-meta">
                                            <span><i class="fas fa-book"></i> Class <?php echo $row['Class']; ?></span>
                                            <span><i class="fas fa-calendar"></i> <?php echo $row['month']; ?></span>
                                            <span class="activity-amount">Rs <?php echo number_format($row['amount']); ?></span>
                                        </div>
                                    </div>
                                </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-2"></i> No recent fee submissions
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Footer -->
                <footer class="footer">
                    <div class="footer-content">
                        <div class="footer-logo">
                            <img src="logo.png" alt="Fazal Public" style="max-width: 50px;">
                            <span>FAZAL PUBLIC MODEL SCHOOL</span>
                        </div>
                        <div class="footer-info">
                            <span class="pk-flag me-3">
                                <i class="fas fa-flag"></i> Pakistani Rupee
                            </span>
                            <span class="text-muted small">
                                <i class="fas fa-copyright"></i> 2026 | Since 2002
                            </span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Chart.js Configuration
        document.addEventListener('DOMContentLoaded', function() {
            <?php
            // Prepare data for chart
            $labels = [];
            $data = [];
            if ($class_distribution->num_rows > 0) {
                while($row = $class_distribution->fetch_assoc()) {
                    $labels[] = "'" . $row['Class'] . "'";
                    $data[] = $row['count'];
                }
            }
            ?>
            
            const ctx = document.getElementById('studentChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [<?php echo implode(',', $labels); ?>],
                    datasets: [{
                        label: 'Number of Students',
                        data: [<?php echo implode(',', $data); ?>],
                        backgroundColor: 'rgba(26, 62, 111, 0.8)',
                        borderColor: '#1a3e6f',
                        borderWidth: 2,
                        borderRadius: 8,
                        barPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>