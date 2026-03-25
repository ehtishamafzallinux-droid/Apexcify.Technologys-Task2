<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Get fee statistics
$total_collection = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_submissions")->fetch_assoc()['total'];
$paid_count = $conn->query("SELECT COUNT(DISTINCT student_id) as total FROM fee_submissions WHERE month = 'February' AND year = 2026")->fetch_assoc()['total'];
$pending_count = $conn->query("SELECT COUNT(*) as total FROM students s WHERE NOT EXISTS (SELECT 1 FROM fee_submissions f WHERE f.student_id = s.id AND f.month = 'February' AND f.year = 2026)")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Report - Fazal Public</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1a3e6f;
            --secondary: #0a2a4a;
            --gold: #ffd700;
        }
        
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-content {
            padding: 30px;
            min-height: 100vh;
        }
        
        .page-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 5px solid var(--primary);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stats-card h5 {
            color: #6c757d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stats-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 15px 0 5px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid var(--primary);
            padding: 18px 25px;
        }
        
        .card-header h5 {
            margin: 0;
            color: var(--primary);
            font-weight: 600;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            padding: 12px;
            border: none;
        }
        
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: rgba(26,62,111,0.05);
        }
        
        .badge-paid {
            background: #d4edda;
            color: #155724;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge-pending {
            background: #f8d7da;
            color: #721c24;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .pk-flag {
            background: linear-gradient(90deg, #01411C 0%, #01411C 33%, white 33%, white 100%);
            padding: 5px 12px;
            border-radius: 20px;
            color: black;
            font-weight: 600;
            font-size: 12px;
        }
        
        .amount {
            font-weight: 700;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>
            
            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 main-content">
                
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="page-title"><i class="fas fa-chart-bar me-2" style="color: var(--gold);"></i>Fee Collection Report</h2>
                        <p class="text-muted mb-0">View class-wise fee collection details</p>
                    </div>
                    <span class="pk-flag">
                        <i class="fas fa-flag me-1"></i> Pakistani Rupee
                    </span>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h5><i class="fas fa-coins me-1"></i> Total Collection</h5>
                            <h3 class="text-success">Rs <?php echo number_format($total_collection); ?></h3>
                            <small class="text-muted">All Time</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h5><i class="fas fa-check-circle me-1"></i> Paid Students</h5>
                            <h3 class="text-primary"><?php echo $paid_count; ?></h3>
                            <small class="text-muted">February 2026</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h5><i class="fas fa-clock me-1"></i> Pending Students</h5>
                            <h3 class="text-danger"><?php echo $pending_count; ?></h3>
                            <small class="text-muted">Need Attention</small>
                        </div>
                    </div>
                </div>
                
                <!-- Class-wise Report Table -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chalkboard-teacher me-2"></i> Class-wise Fee Collection (February 2026)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Total Students</th>
                                        <th>Paid</th>
                                        <th>Pending</th>
                                        <th>Collection</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $class_report = $conn->query("SELECT s.Class, COUNT(DISTINCT s.id) as total, COUNT(DISTINCT f.student_id) as paid, COALESCE(SUM(f.amount),0) as collected FROM students s LEFT JOIN fee_submissions f ON s.id = f.student_id AND f.month='February' AND f.year=2026 GROUP BY s.Class ORDER BY s.Class");
                                    if($class_report->num_rows > 0):
                                        while($row = $class_report->fetch_assoc()):
                                            $pending = $row['total'] - $row['paid'];
                                            $status_class = ($pending == 0) ? 'badge-paid' : 'badge-pending';
                                            $status_text = ($pending == 0) ? 'Complete' : 'Pending';
                                    ?>
                                    <tr>
                                        <td><strong><?php echo $row['Class']; ?></strong></td>
                                        <td><?php echo $row['total']; ?></td>
                                        <td class="text-success"><?php echo $row['paid']; ?></td>
                                        <td class="text-danger"><?php echo $pending; ?></td>
                                        <td class="amount">Rs <?php echo number_format($row['collected']); ?></td>
                                        <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">No data available</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Note -->
                <div class="mt-4 text-center text-muted small">
                    <hr>
                    <p><i class="fas fa-info-circle me-1"></i> Report generated on <?php echo date('d M Y'); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>