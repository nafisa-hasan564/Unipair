<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isAdminLoggedIn()) redirect('/unipair/admin/admin-dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $email    = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $error = 'Please fill in all fields.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']    = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                redirect('/unipair/admin/admin-dashboard.php');
            } else {
                $error = 'Incorrect email or password.';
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
    <title>Admin Login — UniPair</title>
    <link rel="stylesheet" href="/unipair/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="logo-icon">𝕹</span>
            <span class="logo-text">UniPair</span>
        </div>

        <h1 class="auth-title">Admin access</h1>
       

        <?php if ($error): ?>
        <div class="flash flash-error"><?= clean($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">

            <div class="form-group">
                <label class="form-label">Admin email</label>
                <input type="email" name="email" class="form-input"
                    placeholder="admin@unipair.com"
                    value="<?= clean($_POST['email'] ?? '') ?>"
                    required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input"
                    placeholder="Admin password" required>
            </div>

            <button type="submit" class="btn btn-primary"
                style="width:100%;justify-content:center;margin-top:4px">
                Log in as admin
            </button>
        </form>

        <p class="auth-footer" style="margin-top:20px">
            <a href="/unipair/pages/login.php" style="color:var(--gray-400)">
                ← Back to student login
            </a>
        </p>
    </div>
</div>
<script src="/unipair/public/js/main.js"></script>
</body>
</html>