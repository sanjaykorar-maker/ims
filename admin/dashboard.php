<?php
// Sanjay Computer Academy - Admin Dashboard
require_once '../config.php';
requireLogin();

// Check if admin is logged in
if (!hasRole('admin')) {
    header('Location: ../index.php');
    exit();
}

$user = getUserData($_SESSION['user_id'], 'admin');
$stats = getDashboardStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sanjay Computer Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: #4f46e5;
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
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
                            <i class="fas fa-users me-2"></i>Students
                        </a>
                        <a href="teachers.php" class="nav-link">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                        </a>
                        <a href="courses.php" class="nav-link">
                            <i class="fas fa-book me-2"></i>Courses
                        </a>
                        <a href="reports.php" class="nav-link">
                            <i class="fas fa-chart-bar me-2"></i>Reports
                        </a>
                        <a href="notices.php" class="nav-link">
                            <i class="fas fa-bullhorn me-2"></i>Notices
                        </a>
                        <a href="settings.php" class="nav-link">
                            <i class="fas fa-cog me-2"></i>Settings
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
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h2>
                    <div>
                        Welcome, <?php echo htmlspecialchars($user['name']); ?>!
                        <a href="../logout.php?logout=true" class="btn btn-outline-danger btn-sm ms-2">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <div class="icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3><?php echo $stats['total_students']; ?></h3>
                            <p>Total Students</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <div class="icon text-success">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h3><?php echo $stats['total_teachers']; ?></h3>
                            <p>Total Teachers</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <div class="icon text-info">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3><?php echo $stats['total_courses']; ?></h3>
                            <p>Total Courses</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <div class="icon text-warning">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <h3><?php echo formatCurrency($stats['pending_fee']); ?></h3>
                            <p>Pending Fee</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Notices -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="stats-card">
                            <h5><i class="fas fa-bullhorn me-2"></i>Recent Notices</h5>
                            <?php if (empty($stats['recent_notices'])): ?>
                                <p class="text-muted">No notices available.</p>
                            <?php else: ?>
                                <?php foreach ($stats['recent_notices'] as $notice): ?>
                                    <div class="notice-card">
                                        <h6><?php echo htmlspecialchars($notice['title']); ?></h6>
                                        <p class="mb-1"><?php echo htmlspecialchars(substr($notice['description'], 0, 100)) . '...'; ?></p>
                                        <small class="text-muted"><?php echo formatDate($notice['date']); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <a href="notices.php" class="btn btn-primary btn-sm">View All Notices</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="stats-card">
                            <h5><i class="fas fa-chart-pie me-2"></i>Quick Actions</h5>
                            <div class="d-grid gap-2">
                                <a href="students.php" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Add New Student
                                </a>
                                <a href="teachers.php" class="btn btn-outline-success">
                                    <i class="fas fa-plus me-2"></i>Add New Teacher
                                </a>
                                <a href="courses.php" class="btn btn-outline-info">
                                    <i class="fas fa-plus me-2"></i>Add New Course
                                </a>
                                <a href="reports.php" class="btn btn-outline-warning">
                                    <i class="fas fa-chart-bar me-2"></i>View Reports
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Students Table -->
                <div class="table-responsive">
                    <h5><i class="fas fa-users me-2"></i>Recent Students</h5>
                    <table class="table table-striped" id="recentStudentsTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Phone</th>
                                <th>Admission Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT s.*, c.course_name FROM students s LEFT JOIN courses c ON s.course_id = c.id ORDER BY s.created_at DESC LIMIT 5");
                            $recentStudents = $stmt->fetchAll();

                            foreach ($recentStudents as $student):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['course_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td><?php echo formatDate($student['admission_date']); ?></td>
                                    <td>
                                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#recentStudentsTable').DataTable({
                "ordering": false,
                "searching": false,
                "paging": false,
                "info": false
            });
        });
    </script>
</body>
</html>
