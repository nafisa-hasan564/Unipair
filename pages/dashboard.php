<?php
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$sid = $_SESSION['student_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE owner_id = ?");
$stmt->execute([$sid]);
$projects_created = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ?");
$stmt->execute([$sid]);
$apps_sent = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND status = 'Accepted'");
$stmt->execute([$sid]);
$teams_joined = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT 'applied' as type, p.title, a.applied_at as time
    FROM applications a JOIN projects p ON a.project_id = p.id
    WHERE a.student_id = ?
    UNION ALL
    SELECT 'created' as type, title, created_at as time
    FROM projects WHERE owner_id = ?
    ORDER BY time DESC LIMIT 6
");
$stmt->execute([$sid, $sid]);
$activity = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?= clean($_SESSION['student_name']) ?></p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?= $projects_created ?></div>
        <div class="stat-label">Projects created</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $apps_sent ?></div>
        <div class="stat-label">Applications sent</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $teams_joined ?></div>
        <div class="stat-label">Teams joined</div>
    </div>
</div>

<div class="two-col">
    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:16px">Recent activity</h2>
        <?php if (empty($activity)): ?>
        <div class="empty-state"><p>No activity yet. Browse projects or create one.</p></div>
        <?php else: ?>
        <div class="activity-list">
            <?php foreach ($activity as $item): ?>
            <div class="activity-item">
                <div class="activity-dot <?= $item['type'] === 'created' ? 'black' : 'green' ?>"></div>
                <div>
                    <div class="activity-text">
                        <?= $item['type'] === 'created' ? 'Created' : 'Applied to' ?>
                        <strong><?= clean($item['title']) ?></strong>
                    </div>
                    <div class="activity-time"><?= date('M j, Y', strtotime($item['time'])) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:16px">Quick actions</h2>
        <div style="display:flex;flex-direction:column;gap:10px">
            <a href="/unipair/pages/projects.php" class="btn btn-secondary" style="justify-content:flex-start">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Browse all projects
            </a>
            <a href="/unipair/pages/my-projects.php?tab=create" class="btn btn-primary" style="justify-content:flex-start">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Create a new project
            </a>
            <a href="/unipair/pages/profile.php" class="btn btn-secondary" style="justify-content:flex-start">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Edit your profile
            </a>
            <a href="/unipair/pages/my-projects.php" class="btn btn-secondary" style="justify-content:flex-start">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
    View project boards
</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>