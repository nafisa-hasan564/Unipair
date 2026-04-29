<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) redirect('/unipair/pages/dashboard.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $student_id = clean($_POST['student_id'] ?? '');
        $full_name  = clean($_POST['full_name'] ?? '');
        $department = clean($_POST['department'] ?? '');
        $semester   = (int)($_POST['semester'] ?? 0);
        $skills     = clean($_POST['skills'] ?? '');
        $password   = $_POST['password'] ?? '';
        $confirm    = $_POST['confirm_password'] ?? '';

        if (!$student_id) $errors[] = 'Student ID is required.';
        if (!$full_name)  $errors[] = 'Full name is required.';
        if (!$department) $errors[] = 'Department is required.';
        if ($semester < 1 || $semester > 12) $errors[] = 'Enter a valid semester (1–12).';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
            $stmt->execute([$student_id]);
            if ($stmt->fetch()) {
                $errors[] = 'That Student ID is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO students (student_id, full_name, department, semester, skills, password) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$student_id, $full_name, $department, $semester, $skills, $hash]);
                setFlash('success', 'Account created! Please log in.');
                redirect('/unipair/pages/login.php');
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
    <title>Register — UniPair</title>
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

        <h1 class="auth-title">Create your account</h1>
        <p class="auth-subtitle">Join your university's project network</p>

        <?php if (!empty($errors)): ?>
        <div class="flash flash-error">
            <?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">

            <div class="two-col">
                <div class="form-group">
                <label class="form-label">ID</label>
                <input type="text" name="student_id" class="form-input" 
    placeholder="e.g. 232-35-564" 
    pattern="^\d{3}-\d{2}-\d{3}$" 
    title="Format: 232-35-564"
    value="<?= clean($_POST['student_id'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-input" placeholder="Your full name" value="<?= clean($_POST['full_name'] ?? '') ?>" required>
                </div>
            </div>

            <div class="two-col">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-input" placeholder="e.g. Computer Science" value="<?= clean($_POST['department'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select" required>
                        <option value="">Select</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Skills <span style="color:var(--gray-400);font-weight:400">(comma separated)</span></label>
                <input type="text" name="skills" class="form-input" placeholder="e.g. Python, React, UI Design" value="<?= clean($_POST['skills'] ?? '') ?>">
            </div>

            <div class="two-col">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-input" placeholder="Repeat password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px">Create account</button>
        </form>

        <p class="auth-footer">Already have an account? <a href="/unipair/pages/login.php">Log in</a></p>
    </div>
</div>
</body>
</html>
