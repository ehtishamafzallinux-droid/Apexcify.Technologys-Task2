<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM fee_structure ORDER BY id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Structure - Fazal Public</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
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
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid var(--primary);
            padding: 20px 25px;
        }
        
        .card-header h5 {
            margin: 0;
            color: var(--primary);
            font-weight: 700;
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
            white-space: nowrap;
        }
        
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: rgba(26,62,111,0.05);
        }
        
        .fee-amount {
            font-weight: 600;
            color: var(--primary);
        }
        
        .total-amount {
            background: #e8f0fe;
            font-weight: 700;
            color: var(--primary);
        }
        
        .pk-flag {
            background: linear-gradient(90deg, #01411C 0%, #01411C 33%, white 33%, white 100%);
            padding: 5px 12px;
            border-radius: 20px;
            color: black;
            font-weight: 600;
            font-size: 12px;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary);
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
                        <h2 class="page-title"><i class="fas fa-rupee-sign me-2" style="color: var(--gold);"></i>Fee Structure</h2>
                        <p class="text-muted mb-0">Class-wise monthly fee details</p>
                    </div>
                    <span class="pk-flag">
                        <i class="fas fa-flag me-1"></i> Pakistani Rupee
                    </span>
                </div>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h6 class="text-muted">Total Classes</h6>
                            <h3 class="text-primary"><?php echo $result->num_rows; ?></h3>
                            <small>Nursery to 10th</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h6 class="text-muted">Fee Range</h6>
                            <h3 class="text-primary">Rs 1,500 - 3,500</h3>
                            <small>Per month</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h6 class="text-muted">Maximum Total</h6>
                            <h3 class="text-primary">Rs 6,700</h3>
                            <small>With all fees</small>
                        </div>
                    </div>
                </div>
                
                <!-- Fee Structure Table -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list me-2"></i> Class-wise Monthly Fee Structure</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Monthly Fee</th>
                                        <th>Admission Fee</th>
                                        <th>Exam Fee</th>
                                        <th>Transport Fee</th>
                                        <th>Total</th>
                                    </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $result->data_seek(0);
                                        while($row = $result->fetch_assoc()) {
                                            $total = $row['monthly_fee'] + $row['admission_fee'] + $row['exam_fee'] + $row['transport_fee'];
                                            echo "<tr>";
                                            echo "<td><strong>" . $row['class_name'] . "</strong></td>";
                                            echo "<td class='fee-amount'>Rs " . number_format($row['monthly_fee']) . "</td>";
                                            echo "<td>Rs " . number_format($row['admission_fee']) . "</td>";
                                            echo "<td>Rs " . number_format($row['exam_fee']) . "</td>";
                                            echo "<td>Rs " . number_format($row['transport_fee']) . "</td>";
                                            echo "<td class='total-amount'>Rs " . number_format($total) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-4'>No fee structure found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                             </table>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Note -->
                <div class="text-center text-muted small mt-4">
                    <hr>
                    <p><i class="fas fa-info-circle me-1"></i> All amounts are in Pakistani Rupees (PKR)</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>