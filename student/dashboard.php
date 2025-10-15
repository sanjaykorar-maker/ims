<?php
// Sanjay Computer Academy - Student Dashboard
require_once '../config.php';
requireLogin();

// Check if student is logged in
if (!hasRole('student')) {
    header('Location: ../index.php');
    exit();
}

$student = getUserData($_SESSION['user_id'], 'student');

// Get student's test results
try {
    $stmt = $pdo->prepare("SELECT * FROM tests WHERE student_id = ? ORDER BY test_date DESC LIMIT 10");
    $stmt->execute([$_SESSION['user_id']]);
    $testResults = $stmt->fetchAll();
} catch(PDOException $e) {
    $testResults = [];
}

// Get student's fee transactions
try {
    $stmt = $pdo->prepare("SELECT * FROM fee_transactions WHERE student_id = ? ORDER BY date DESC LIMIT 5");
    $stmt->execute([$_SESSION['user_id']]);
    $feeTransactions = $stmt->fetchAll();
} catch(PDOException $e) {
    $feeTransactions = [];
}

// Get recent notices
try {
    $stmt = $pdo->query("SELECT * FROM notices ORDER BY date DESC LIMIT 5");
    $notices = $stmt->fetchAll();
} catch(PDOException $e) {
    $notices = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Sanjay Computer Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: #2563eb;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }
        .main-content {
            padding: 20px;
        }
        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e5e7eb;
        }
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        .stats-card .icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .stats-card h3 {
            font-size: 2rem;
            font-weight: bold;
            margin: 0;
        }
        .stats-card p {
            color: #6c757d;
            margin: 0;
        }
        .notice-card {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .table-responsive {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .fee-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .fee-paid {
            background-color: #d1fae5;
            color: #065f46;
        }
        .fee-pending {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3">
                    <h4 class="mb-4">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Sanjay Computer Academy
                    </h4>

                    <div class="text-center mb-4">
                        <img src="../assets/images/logo-placeholder.png" alt="Logo" class="img-fluid" style="max-height: 60px;">
                    </div>

                    <nav class="nav flex-column">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="profile.php" class="nav-link">
                            <i class="fas fa-user me-2"></i>Profile
                        </a>
                        <a href="test_results.php" class="nav-link">
                            <i class="fas fa-chart-bar me-2"></i>Test Results
                        </a>
                        <a href="fee_details.php" class="nav-link">
                            <i class="fas fa-rupee-sign me-2"></i>Fee Details
                        </a>
                        <a href="notices.php" class="nav-link">
                            <i class="fas fa-bullhorn me-2"></i>Notices
                        </a>
                        <a href="../logout.php?logout=true" class="nav-link">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Student Dashboard</h2>
                    <div>
                        Welcome, <?php echo htmlspecialchars($student['name']); ?>!
                        <a href="../logout.php?logout=true" class="btn btn-outline-danger btn-sm ms-2">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </div>
                </div>

                <!-- Profile Overview -->
                <div class="profile-card">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <?php if ($student['photo']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($student['photo']); ?>"
                                     alt="Profile Photo" class="profile-photo">
                            <?php else: ?>
                                <div class="profile-photo bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <div class="mt-2">
                                <a href="profile.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit Profile
                                </a>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone']); ?></p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course_name'] ?? 'Not Assigned'); ?></p>
                                    <p><strong>Admission Date:</strong> <?php echo formatDate($student['admission_date']); ?></p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Total Fee:</strong> <?php echo formatCurrency($student['total_fee']); ?></p>
                                    <p><strong>Paid Fee:</strong> <?php echo formatCurrency($student['paid_fee']); ?></p>
                                    <p><strong>Balance:</strong>
                                        <span class="fee-status <?php echo $student['balance_fee'] > 0 ? 'fee-pending' : 'fee-paid'; ?>">
                                            <?php echo formatCurrency($student['balance_fee']); ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-primary">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <h3><?php echo formatCurrency($student['paid_fee']); ?></h3>
                            <p>Paid Fee</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3><?php echo formatCurrency($student['balance_fee']); ?></h3>
                            <p>Pending Fee</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-info">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3><?php echo count($testResults); ?></h3>
                            <p>Test Results</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-success">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <h3><?php echo count($feeTransactions); ?></h3>
                            <p>Fee Receipts</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Test Results -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <h5><i class="fas fa-chart-bar me-2"></i>Recent Test Results</h5>
                            <?php if (empty($testResults)): ?>
                                <p class="text-muted">No test results available.</p>
                            <?php else: ?>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Marks</th>
                                            <th>Month</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($testResults as $test): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($test['subject']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $test['marks_obtained'] >= 60 ? 'success' : ($test['marks_obtained'] >= 40 ? 'warning' : 'danger'); ?>">
                                                        <?php echo $test['marks_obtained'] . '/' . $test['total_marks']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($test['month']); ?></td>
                                                <td>
                                                    <a href="test_results.php" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-download"></i> PDF
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <a href="test_results.php" class="btn btn-primary btn-sm">View All Results</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Fee Transactions -->
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <h5><i class="fas fa-receipt me-2"></i>Recent Fee Payments</h5>
                            <?php if (empty($feeTransactions)): ?>
                                <p class="text-muted">No fee payments recorded.</p>
                            <?php else: ?>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Receipt</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($feeTransactions as $fee): ?>
                                            <tr>
                                                <td><?php echo formatDate($fee['date']); ?></td>
                                                <td><?php echo formatCurrency($fee['amount']); ?></td>
                                                <td><?php echo htmlspecialchars($fee['receipt_no']); ?></td>
                                                <td>
                                                    <a href="fee_details.php" class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-download"></i> PDF
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <a href="fee_details.php" class="btn btn-success btn-sm">View All Receipts</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Notices -->
                <div class="table-responsive">
                    <h5><i class="fas fa-bullhorn me-2"></i>Recent Notices</h5>
                    <?php if (empty($notices)): ?>
                        <p class="text-muted">No notices available.</p>
                    <?php else: ?>
                        <?php foreach ($notices as $notice): ?>
                            <div class="notice-card">
                                <h6><?php echo htmlspecialchars($notice['title']); ?></h6>
                                <p class="mb-1"><?php echo htmlspecialchars(substr($notice['description'], 0, 150)) . (strlen($notice['description']) > 150 ? '...' : ''); ?></p>
                                <small class="text-muted"><?php echo formatDate($notice['date']); ?></small>
                            </div>
                        <?php endforeach; ?>
                        <a href="notices.php" class="btn btn-warning btn-sm">View All Notices</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
