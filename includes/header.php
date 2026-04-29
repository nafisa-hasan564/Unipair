<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

$flash = getFlash();
$current_page = basename($_SERVER['PHP_SELF']);

if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT full_name, student_id FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $current_user = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPair</title>
    <link rel="stylesheet" href="/unipair/public/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<?php if (isLoggedIn()): ?>
<div class="app-layout">
    
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <span class="logo-icon">𝕹</span>
            <span class="logo-text">UniPair</span>
        </div>

        <nav class="sidebar-nav">
            <a href="/unipair/pages/dashboard.php" class="nav-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="/unipair/pages/projects.php" class="nav-item <?= $current_page === 'projects.php' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                Browse Projects
            </a>
            <a href="/unipair/pages/my-projects.php" class="nav-item <?= $current_page === 'my-projects.php' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                My Projects
            </a>
            <a href="/unipair/pages/profile.php" class="nav-item <?= $current_page === 'profile.php' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($current_user['full_name'], 0, 1)) ?></div>
                <div class="user-details">
                    <span class="user-name"><?= clean($current_user['full_name']) ?></span>
                    <span class="user-id"><?= clean($current_user['student_id']) ?></span>
                </div>
            </div>
            <a href="/unipair/pages/logout.php" class="logout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
        </div>
    </aside>

    
    <main class="main-content">
        <?php if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>">
            <?= clean($flash['message']) ?>
        </div>
        <?php endif; ?>
<?php else: ?>
<div class="public-layout">
    <?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>">
        <?= clean($flash['message']) ?>
    </div>
    <?php endif; ?>
<?php endif; ?>