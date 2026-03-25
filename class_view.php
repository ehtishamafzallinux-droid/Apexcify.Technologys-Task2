<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$class = $_GET['class'] ?? 'Playgroup';

// Get class teacher
$teacher_sql = "SELECT teacher_name FROM classes WHERE class_name = '$class'";
$teacher_result = $conn->query($teacher_sql);
$teacher_name = "Not Assigned";
if($teacher_result && $teacher_result->num_rows > 0) {
    $teacher = $teacher_result->fetch_assoc();
    $teacher_name = $teacher['teacher_name'];
}

// Get students
if(strpos($class, 'Class') !== false) {
    $class_number = str_replace('Class ', '', $class);
    $students_sql = "SELECT * FROM students WHERE Class = '$class' OR Class = '{$class_number}th' ORDER BY Student_name";
} else {
    $students_sql = "SELECT * FROM students WHERE Class = '$class' ORDER BY Student_name";
}
$students_result = $conn->query($students_sql);
$total_students = $students_result->num_rows;

// Get monthly fee
$fee_sql = "SELECT monthly_fee FROM fee_structure WHERE class_name = '$class'";
$fee_result = $conn->query($fee_sql);
if($fee_result && $fee_result->num_rows > 0) {
    $monthly_fee = $fee_result->fetch_assoc()['monthly_fee'];
} else {
    $class_clean = str_replace('Class ', '', $class);
    $fee_sql2 = "SELECT monthly_fee FROM fee_structure WHERE class_name = '{$class_clean}th'";
    $fee_result2 = $conn->query($fee_sql2);
    $monthly_fee = ($fee_result2 && $fee_result2->num_rows > 0) ? $fee_result2->fetch_assoc()['monthly_fee'] : 3000;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $class; ?> - Fazal Public</title>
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
        .class-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .teacher-badge {
            background: var(--gold);
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
        }
        .monthly-fee-box {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            border: 1px solid var(--gold);
        }
        .monthly-fee-box h2 {
            color: var(--gold);
            font-weight: 700;
            margin: 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-header {
            background: var(--primary);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .add-btn {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
        }
        .table thead th {
            background: #f8f9fa;
            color: var(--primary);
            font-weight: 600;
            border-bottom: 2px solid var(--primary);
            padding: 12px;
            text-align: center;
        }
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            text-align: center;
        }
        .roll-badge {
            background: #e8f0fe;
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
        }
        .amount-paid {
            color: #28a745;
            font-weight: 600;
        }
        .amount-pending {
            color: #dc3545;
            font-weight: 600;
        }
        .method-badge {
            background: #e9ecef;
            color: #495057;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
        }
        .pay-btn {
            background: var(--primary);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>
            
            <div class="col-lg-10 col-md-9 main-content">
                
                <!-- Class Header -->
                <div class="class-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2><i class="fas fa-chalkboard-teacher me-2" style="color: var(--gold);"></i> Class <?php echo $class; ?></h2>
                            <div class="teacher-badge mt-2">
                                <i class="fas fa-user-graduate me-2"></i> Class Teacher: <?php echo $teacher_name; ?>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="monthly-fee-box">
                                <small>Monthly Fee</small>
                                <h2>Rs <?php echo number_format($monthly_fee); ?></h2>
                                <small>per student</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Students Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Enrolled Students - <?php echo $class; ?> (<?php echo $total_students; ?>)</h5>
                        <a href="register.php?class=<?php echo urlencode($class); ?>" class="add-btn">
                            <i class="fas fa-plus-circle me-1"></i> Add Student
                        </a>
                    </div>
                    
                    <div class="card-body p-0">
                        <?php if($total_students > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Roll No</th>
                                        <th>Amount (Paid)</th>
                                        <th>Pending</th>
                                        <th>Method</th>
                                        <th>Date</th>
                                    </thead>
                                <tbody>
                                    <?php 
                                    $counter = 1;
                                    while($student = $students_result->fetch_assoc()): 
                                    
                                    // Get latest fee submission
                                    $fee_sql = "SELECT amount, payment_method, payment_date 
                                                FROM fee_submissions 
                                                WHERE student_id = " . $student['id'] . " 
                                                ORDER BY payment_date DESC LIMIT 1";
                                    $fee_result = $conn->query($fee_sql);
                                    $fee_data = $fee_result->fetch_assoc();
                                    
                                    // Get total paid
                                    $total_sql = "SELECT COALESCE(SUM(amount), 0) as total 
                                                  FROM fee_submissions 
                                                  WHERE student_id = " . $student['id'];
                                    $total_result = $conn->query($total_sql);
                                    $total_paid = $total_result->fetch_assoc()['total'];
                                    
                                    // Pending = Monthly Fee - Total Paid
                                    $pending = $monthly_fee - $total_paid;
                                    if($pending < 0) $pending = 0;
                                    ?>
                                    <tr>
                                        <td><strong><?php echo $counter++; ?></strong></td>
                                        <td class="text-start"><i class="fas fa-user-circle me-2 text-primary"></i> <?php echo $student['Student_name']; ?></td>
                                        <td><span class="roll-badge"><?php echo $student['Roll_No']; ?></span></td>
                                        <td class="amount-paid">
                                            <?php if($total_paid > 0): ?>
                                                Rs <?php echo number_format($total_paid); ?>
                                            <?php else: ?>
                                                Rs 0
                                            <?php endif; ?>
                                        </td>
                                        <td class="amount-pending">Rs <?php echo number_format($pending); ?></td>
                                        <td>
                                            <?php if($fee_data && $fee_data['payment_method']): ?>
                                                <span class="method-badge">
                                                    <i class="fas fa-<?php echo ($fee_data['payment_method'] == 'Cash') ? 'money-bill-wave' : (($fee_data['payment_method'] == 'Online') ? 'globe' : 'credit-card'); ?> me-1"></i>
                                                    <?php echo $fee_data['payment_method']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">---</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($fee_data && $fee_data['payment_date']): ?>
                                                <?php echo date('d M Y', strtotime($fee_data['payment_date'])); ?>
                                            <?php else: ?>
                                                <a href="submit_fee.php?student_id=<?php echo $student['id']; ?>" class="pay-btn">
                                                    <i class="fas fa-rupee-sign me-1"></i> Pay
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
                            <h5>No students enrolled in <?php echo $class; ?></h5>
                            <a href="register.php?class=<?php echo urlencode($class); ?>" class="btn btn-primary mt-3">Add First Student</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>