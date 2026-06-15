<?php
session_start();
if (isset($_SESSION['faculty_id'])) { header('Location: dashboard.php'); exit(); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../includes/config.php';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT fu.id, fu.faculty_id, fu.password, f.name, f.department, f.position FROM faculty_users fu JOIN faculty f ON fu.faculty_id = f.faculty_id WHERE fu.username = ?");
        if (!$stmt) { $error = 'DB error: ' . $conn->error; }
        else {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['faculty_id'] = $user['faculty_id'];
                $_SESSION['faculty_name'] = $user['name'];
                $_SESSION['faculty_dept'] = $user['department'];
                $_SESSION['faculty_position'] = $user['position'];
                header('Location: dashboard.php'); exit();
            } else { $error = 'Invalid username or password.'; }
        }
        $conn->close();
    } else { $error = 'Please fill in all fields.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>ESTI - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body class="login-page">
<div class="login-wrapper">
    <div class="login-bg-card">
        <div class="login-form-card">
            <div class="login-logo">
                      <img src="../css/asset/jjjjjj.PNG" alt="ESTI">
            </div>
            <h2 class="login-school-name">EDUCATIONAL SYSTEMS<br>TECHNOLOGICAL INSTITUTE</h2>
            <p class="login-subtitle">College Grading Management System</p>

            <div class="mb-3">
                <span class="badge text-white mb-3" style="background:#1a5c38;font-size:12px;padding:6px 16px;border-radius:20px;letter-spacing:0.8px;">
                    <i class="fa fa-chalkboard-teacher me-1"></i> FACULTY PORTAL
                </span>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger py-2 small" role="alert">
                <i class="fa fa-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label login-label">Username</label>
                    <div class="input-group login-input-group">
                        <span class="input-group-text login-input-icon"><i class="fa fa-user"></i></span>
                        <input type="text" class="form-control login-input" name="username"
                               placeholder="Enter your username" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label login-label">Password</label>
                    <div class="input-group login-input-group">
                        <span class="input-group-text login-input-icon"><i class="fa fa-lock"></i></span>
                        <input type="password" class="form-control login-input" name="password"
                               id="passwordField" placeholder="Enter your password" required>
                        <button type="button" class="btn login-eye-btn" onclick="togglePassword()">
                            <i class="fa fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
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