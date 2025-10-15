<?php
// Sanjay Computer Academy - Teacher Dashboard
require_once '../config.php';
requireLogin();

// Check if teacher is logged in
if (!hasRole('teacher')) {
    header('Location: ../index.php');
    exit();
}

$teacher = getUserData($_SESSION['user_id'], 'teacher');

// Get teacher's assigned course students
try {
    if ($teacher['assigned_course_id']) {
        $stmt = $pdo->prepare("SELECT s.*, c.course_name FROM students s LEFT JOIN courses c ON s.course_id = c.id WHERE s.course_id = ? ORDER BY s.name");
        $stmt->execute([$teacher['assigned_course_id']]);
        $students = $stmt->fetchAll();
    } else {
        $students = [];
    }
} catch(PDOException $e) {
    $students = [];
}

// Get recent test results for teacher's course
try {
    if ($teacher['assigned_course_id']) {
        $stmt = $pdo->prepare("SELECT t.*, s.name as student_name FROM tests t JOIN students s ON t.student_id = s.id WHERE s.course_id = ? ORDER BY t.test_date DESC LIMIT 10");
        $stmt->execute([$teacher['assigned_course_id']]);
        $recentTests = $stmt->fetchAll();
    } else {
        $recentTests = [];
    }
} catch(PDOException $e) {
    $recentTests = [];
}

// Get recent fee transactions for teacher's course
try {
    if ($teacher['assigned_course_id']) {
        $stmt = $pdo->prepare("SELECT ft.*, s.name as student_name FROM fee_transactions ft JOIN students s ON ft.student_id = s.id WHERE s.course_id = ? ORDER BY ft.date DESC LIMIT 5");
        $stmt->execute([$teacher['assigned_course_id']]);
        $recentFees = $stmt->fetchAll();
    } else {
        $recentFees = [];
    }
} catch(PDOException $e) {
    $recentFees = [];
}

// Get dashboard statistics
$stats = [
    'total_students' => count($students),
    'recent_tests' => count($recentTests),
    'recent_fees' => count($recentFees),
    'course_name' => $teacher['course_name'] ?? 'Not Assigned'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Sanjay Computer Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: #059669;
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
        .table-responsive {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .action-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        .action-card h5 {
            margin-bottom: 15px;
        }
        .action-card .btn {
            margin: 5px;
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
                        <a href="students.php" class="nav-link">
                            <i class="fas fa-users me-2"></i>My Students
                        </a>
                        <a href="add_marks.php" class="nav-link">
                            <i class="fas fa-plus me-2"></i>Add Marks
                        </a>
                        <a href="add_fee.php" class="nav-link">
                            <i class="fas fa-plus me-2"></i>Add Fee Payment
                        </a>
                        <a href="reports.php" class="nav-link">
                            <i class="fas fa-chart-bar me-2"></i>Reports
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
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Teacher Dashboard</h2>
                    <div>
                        Welcome, <?php echo htmlspecialchars($teacher['name']); ?>!
                        <a href="../logout.php?logout=true" class="btn btn-outline-danger btn-sm ms-2">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </div>
                </div>

                <!-- Profile Overview -->
                <div class="profile-card">
                    <div class="row">
                        <div class="col-md-8">
                            <h3><?php echo htmlspecialchars($teacher['name']); ?></h3>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($teacher['email']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($teacher['phone']); ?></p>
                            <p><strong>Subject:</strong> <?php echo htmlspecialchars($teacher['subject'] ?? 'Not Assigned'); ?></p>
                            <p><strong>Assigned Course:</strong> <?php echo htmlspecialchars($stats['course_name']); ?></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-grid gap-2">
                                <a href="students.php" class="btn btn-primary">
                                    <i class="fas fa-users me-2"></i>View All Students
                                </a>
                                <a href="add_marks.php" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>Add Test Marks
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3><?php echo $stats['total_students']; ?></h3>
                            <p>My Students</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-info">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3><?php echo $stats['recent_tests']; ?></h3>
                            <p>Recent Tests</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-success">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <h3><?php echo $stats['recent_fees']; ?></h3>
                            <p>Recent Fee Entries</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="icon text-warning">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3><?php echo htmlspecialchars($teacher['subject'] ?? 'N/A'); ?></h3>
                            <p>Subject</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="action-card">
                    <h5><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="add_marks.php" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                <br>Add Test Marks
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="add_fee.php" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                <br>Add Fee Payment
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="students.php" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-search fa-2x mb-2"></i>
                                <br>View Students
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="reports.php" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-chart-line fa-2x mb-2"></i>
                                <br>View Reports
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Tables -->
                <div class="row">
                    <!-- Recent Test Results -->
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <h5><i class="fas fa-chart-bar me-2"></i>Recent Test Results</h5>
                            <?php if (empty($recentTests)): ?>
                                <p class="text-muted">No test results recorded yet.</p>
                            <?php else: ?>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>Marks</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($recentTests, 0, 5) as $test): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($test['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($test['subject']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $test['marks_obtained'] >= 60 ? 'success' : ($test['marks_obtained'] >= 40 ? 'warning' : 'danger'); ?>">
                                                        <?php echo $test['marks_obtained'] . '/' . $test['total_marks']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($test['test_date']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <a href="add_marks.php" class="btn btn-primary btn-sm">Add More Marks</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Fee Transactions -->
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <h5><i class="fas fa-receipt me-2"></i>Recent Fee Entries</h5>
                            <?php if (empty($recentFees)): ?>
                                <p class="text-muted">No fee entries recorded yet.</p>
                            <?php else: ?>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($recentFees, 0, 5) as $fee): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($fee['student_name']); ?></td>
                                                <td><?php echo formatCurrency($fee['amount']); ?></td>
                                                <td><?php echo formatDate($fee['date']); ?></td>
                                                <td><?php echo htmlspecialchars($fee['receipt_no']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <a href="add_fee.php" class="btn btn-success btn-sm">Add Fee Payment</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Students Overview -->
                <?php if (!empty($students)): ?>
                    <div class="table-responsive">
                        <h5><i class="fas fa-users me-2"></i>My Students (<?php echo count($students); ?>)</h5>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Fee Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($students, 0, 10) as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                            <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                            <td>
                                                <span class="badge <?php echo $student['balance_fee'] > 0 ? 'bg-danger' : 'bg-success'; ?>">
                                                    <?php echo $student['balance_fee'] > 0 ? 'Pending' : 'Paid'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="add_marks.php?student_id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-plus"></i> Marks
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($students) > 10): ?>
                            <a href="students.php" class="btn btn-outline-primary btn-sm">View All Students</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
