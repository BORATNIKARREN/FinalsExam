<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/config.php';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id, full_name, role, password FROM admin_users WHERE username = ?");
        if (!$stmt) {
            $error = 'Database error: ' . $conn->error . ' — Make sure you imported database.sql first.';
        } else {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['admin_role'] = $user['role'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
            $conn->close();
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESTI - College Grading Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="login-page">

    <!-- Background image card -->
    <div class="login-wrapper">
        <div class="login-bg-card">
            <!-- Login Form Card -->
            <div class="login-form-card">
                <div class="login-logo">
                 <img src="css/asset/jjjjjj.PNG"
                     onerror="this.src='https://via.placeholder.com/80x80/1a5c38/ffffff?text=ESTI'"
                      alt="ESTI Logo" width="80" height="80">
                </div>
                <h2 class="login-school-name">EDUCATIONAL SYSTEMS<br>TECHNOLOGICAL INSTITUTE</h2>
                <p class="login-subtitle">College Grading Management System</p>

                <?php if ($error): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="fa fa-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label login-label">Student ID / Username</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text login-input-icon"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control login-input" name="username"
                                   placeholder="Enter your Student ID" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label login-label">Password</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text login-input-icon"><i class="fa fa-user"></i></span>
                            <input type="password" class="form-control login-input" name="password"
                                   id="passwordField" placeholder="Enter your password" required>
                            <button type="button" class="btn login-eye-btn" onclick="togglePassword()">
                                <i class="fa fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label login-remember" for="rememberMe">Remember me</label>
                        </div>
                        <a href="#" class="login-forgot">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-login w-100">LOGIN</button>
                </form>

                <p class="login-footer">© 2024 Educational Systems Technological Institute</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const field = document.getElementById('passwordField');
            const icon = document.getElementById('eyeIcon');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
