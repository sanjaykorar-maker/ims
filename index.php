<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sanjay Computer Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            background: #4f46e5;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .login-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .login-form {
            padding: 30px;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 12px 16px;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .btn-login {
            background: #4f46e5;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s;
        }
        .btn-login:hover {
            background: #4338ca;
        }
        .user-type-selector {
            margin-bottom: 20px;
        }
        .user-type-selector .btn {
            border-radius: 8px;
            margin: 0 5px;
            padding: 8px 16px;
            font-size: 14px;
        }
        .btn-admin {
            background: #dc2626;
            color: white;
        }
        .btn-teacher {
            background: #059669;
            color: white;
        }
        .btn-student {
            background: #2563eb;
            color: white;
        }
        .btn-admin:hover, .btn-teacher:hover, .btn-student:hover {
            opacity: 0.9;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2><i class="fas fa-graduation-cap me-2"></i>Sanjay Computer Academy</h2>
            <p>Login to your account</p>
        </div>

        <div class="login-form">
            <?php
            session_start();
            require_once 'config.php';

            // Handle logout
            if (isset($_GET['logout'])) {
                session_destroy();
                header('Location: index.php');
                exit();
            }

            $error = '';

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $email = sanitize($_POST['email']);
                $password = $_POST['password'];
                $user_type = $_POST['user_type'];

                if (empty($email) || empty($password) || empty($user_type)) {
                    $error = 'Please fill in all fields.';
                } else {
                    try {
                        switch ($user_type) {
                            case 'admin':
                                $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
                                break;
                            case 'teacher':
                                $stmt = $pdo->prepare("SELECT * FROM teachers WHERE email = ?");
                                break;
                            case 'student':
                                $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
                                break;
                            default:
                                $error = 'Invalid user type.';
                                break;
                        }

                        if (isset($stmt)) {
                            $stmt->execute([$email]);
                            $user = $stmt->fetch();

                            if ($user && password_verify($password, $user['password'])) {
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['user_role'] = $user_type;
                                $_SESSION['user_name'] = $user['name'];

                                // Redirect based on user type
                                switch ($user_type) {
                                    case 'admin':
                                        header('Location: admin/dashboard.php');
                                        break;
                                    case 'teacher':
                                        header('Location: teacher/dashboard.php');
                                        break;
                                    case 'student':
                                        header('Location: student/dashboard.php');
                                        break;
                                }
                                exit();
                            } else {
                                $error = 'Invalid email or password.';
                            }
                        }
                    } catch(PDOException $e) {
                        $error = 'Login failed. Please try again.';
                    }
                }
            }
            ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="user-type-selector">
                    <label class="form-label">Select User Type:</label>
                    <div class="d-flex justify-content-center">
                        <input type="radio" class="btn-check" name="user_type" id="admin" value="admin" required>
                        <label class="btn btn-admin" for="admin">
                            <i class="fas fa-user-shield me-1"></i>Admin
                        </label>

                        <input type="radio" class="btn-check" name="user_type" id="teacher" value="teacher" required>
                        <label class="btn btn-teacher" for="teacher">
                            <i class="fas fa-chalkboard-teacher me-1"></i>Teacher
                        </label>

                        <input type="radio" class="btn-check" name="user_type" id="student" value="student" required>
                        <label class="btn btn-student" for="student">
                            <i class="fas fa-user-graduate me-1"></i>Student
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">© 2025 Sanjay Computer Academy</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
