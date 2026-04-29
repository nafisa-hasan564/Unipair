<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) redirect('/unipair/pages/dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $student_id = clean($_POST['student_id'] ?? '');
        $password   = $_POST['password'] ?? '';

        if (!$student_id || !$password) {
            $error = 'Please fill in all fields.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
            $stmt->execute([$student_id]);
            $student = $stmt->fetch();

            if ($student && password_verify($password, $student['password'])) {
                $_SESSION['student_id']   = $student['id'];
                $_SESSION['student_name'] = $student['full_name'];
                setFlash('success', 'Welcome back, ' . $student['full_name'] . '!');
                redirect('/unipair/pages/dashboard.php');
            } else {
                $error = 'Incorrect Student ID or password.';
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
    <title>Log in — UniPair</title>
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

        <h1 class="auth-title">Welcome back</h1>
        <p class="auth-subtitle">Log in with your Student ID</p>

        <?php if ($error): ?>
        <div class="flash flash-error"><?= clean($error) ?></div>
        <?php endif; ?>

        <?php $flash = getFlash(); if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= clean($flash['message']) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">

            <div class="form-group">
                <label class="form-label">Student ID</label>
                <input type="text" name="student_id" class="form-input" placeholder="e.g. 232-35-564" value="<?= clean($_POST['student_id'] ?? '') ?>" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Your password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px">Log in</button>
        </form>

        <p class="auth-footer">Don't have an account? <a href="/unipair/pages/register.php">Sign up</a></p>
        <p class="auth-footer" style="margin-top:8px"><a href="/unipair/admin/admin-login.php" style="color:var(--gray-400)">Admin login →</a></p>
    </div>
</div>
<script src="/unipair/public/js/main.js"></script>
</body>
</html>