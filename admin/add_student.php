<?php
// Sanjay Computer Academy - Add Student
require_once '../config.php';
requireLogin();

// Check if admin is logged in
if (!hasRole('admin')) {
    header('Location: ../index.php');
    exit();
}

// Get all courses for dropdown
try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY course_name");
    $courses = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = 'Failed to fetch courses.';
    $courses = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $course_id = sanitize($_POST['course_id']);
    $total_fee = sanitize($_POST['total_fee']);
    $admission_date = sanitize($_POST['admission_date']);
    $address = sanitize($_POST['address']);

    // Validate inputs
    if (empty($name) || empty($email) || empty($phone) || empty($course_id) || empty($total_fee) || empty($admission_date)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'A student with this email already exists.';
        } else {
            try {
                // Handle photo upload
                $photo = '';
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    $uploadResult = uploadFile($_FILES['photo'], '../uploads/');
                    if (isset($uploadResult['success'])) {
                        $photo = $uploadResult['filename'];
                    } else {
                        $error = $uploadResult['error'];
                    }
                }

                if (empty($error)) {
                    // Generate default password
                    $defaultPassword = 'student123';
                    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

                    // Insert student
                    $stmt = $pdo->prepare("INSERT INTO students (name, email, phone, password, course_id, total_fee, paid_fee, balance_fee, admission_date, photo, address) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?)");
                    $stmt->execute([$name, $email, $phone, $hashedPassword, $course_id, $total_fee, $total_fee, $admission_date, $photo, $address]);

                    $success = 'Student added successfully! Default password: ' . $defaultPassword;
                }
            } catch(PDOException $e) {
                $error = 'Failed to add student. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Sanjay Computer Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
        .form-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #374151;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #d1d5db;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .btn-primary {
            background: #4f46e5;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
        }
        .btn-primary:hover {
            background: #4338ca;
        }
        .photo-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            object-fit: cover;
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
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="students.php" class="nav-link active">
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
                    <h2><i class="fas fa-user-plus me-2"></i>Add New Student</h2>
                    <a href="students.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Students
                    </a>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Add Student Form -->
                <div class="form-card">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="course_id" class="form-label">Course *</label>
                                    <select class="form-select" id="course_id" name="course_id" required>
                                        <option value="">Select Course</option>
                                        <?php foreach ($courses as $course): ?>
                                            <option value="<?php echo $course['id']; ?>"
                                                    <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($course['course_name']); ?> - <?php echo formatCurrency($course['total_fee']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="total_fee" class="form-label">Total Fee *</label>
                                    <input type="number" class="form-control" id="total_fee" name="total_fee"
                                           step="0.01" min="0"
                                           value="<?php echo isset($_POST['total_fee']) ? htmlspecialchars($_POST['total_fee']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admission_date" class="form-label">Admission Date *</label>
                                    <input type="date" class="form-control" id="admission_date" name="admission_date"
                                           value="<?php echo isset($_POST['admission_date']) ? htmlspecialchars($_POST['admission_date']) : date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            <div class="form-text">Allowed formats: JPG, PNG, GIF. Max size: 5MB</div>
                            <div id="photoPreview" class="mt-2" style="display: none;">
                                <img id="previewImg" class="photo-preview" src="" alt="Photo Preview">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Add Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Photo preview
        document.getElementById('photo').addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            const previewImg = document.getElementById('previewImg');

            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(e.target.files[0]);
            } else {
                preview.style.display = 'none';
            }
        });

        // Auto-fill total fee when course is selected
        document.getElementById('course_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const totalFeeInput = document.getElementById('total_fee');

            if (selectedOption.value) {
                // Extract fee from option text (format: "Course Name - ₹5,000.00")
                const feeText = selectedOption.text.split(' - ')[1];
                if (feeText) {
                    const fee = feeText.replace('₹', '').replace(',', '');
                    totalFeeInput.value = fee;
                }
            }
        });
    </script>
</body>
</html>
