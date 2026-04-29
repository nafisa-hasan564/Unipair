<?php
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$sid = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$sid]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
    } else {
        $full_name  = clean($_POST['full_name'] ?? '');
        $department = clean($_POST['department'] ?? '');
        $semester   = (int)($_POST['semester'] ?? 0);
        $skills     = clean($_POST['skills'] ?? '');

        $stmt = $pdo->prepare("UPDATE students SET full_name=?, department=?, semester=?, skills=? WHERE id=?");
        $stmt->execute([$full_name, $department, $semester, $skills, $sid]);
        $_SESSION['student_name'] = $full_name;
        setFlash('success', 'Profile updated.');
        redirect('/unipair/pages/profile.php');
    }
}

$skills_arr = array_filter(array_map('trim', explode(',', $student['skills'] ?? '')));

$stmt = $pdo->prepare("
    SELECT title, status, 'owner' as role
    FROM projects
    WHERE owner_id = ? AND status != 'Completed'
");
$stmt->execute([$sid]);
$owned = $stmt->fetchAll();


$stmt = $pdo->prepare("
    SELECT p.title, p.status, 'member' as role
    FROM projects p
    JOIN applications a ON p.id = a.project_id
    WHERE a.student_id = ? AND a.status = 'Accepted'
");
$stmt->execute([$sid]);
$joined = $stmt->fetchAll();

$active_projects = array_merge($owned, $joined);
?>

<div class="page-header">
    <h1>Profile</h1>
    <p>Manage your personal details and skills</p>
</div>

<div class="two-col" style="align-items:start">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
            <h2 style="font-size:16px;font-weight:600">Personal details</h2>
            <button id="editToggle" class="btn btn-secondary btn-sm" data-editing="false">Edit profile</button>
        </div>

        <form method="POST" id="profileForm">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">

            <div class="form-group">
                <label class="form-label">Student ID</label>
                <input type="text" class="form-input" value="<?= clean($student['student_id']) ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-input editable" value="<?= clean($student['full_name']) ?>" readonly required>
            </div>
            <div class="two-col">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-input editable" value="<?= clean($student['department']) ?>" readonly required>
                </div>
                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <input type="number" name="semester" class="form-input editable" value="<?= $student['semester'] ?>" min="1" max="12" readonly required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Skills <span style="color:var(--gray-400);font-weight:400">(comma separated)</span></label>
                <input type="text" name="skills" class="form-input editable" value="<?= clean($student['skills']) ?>" readonly>
            </div>
        </form>

        <div class="divider"></div>
        <div class="form-label" style="margin-bottom:10px">Your skills</div>
        <div class="skills-list">
            <?php if (empty($skills_arr)): ?>
            <span style="font-size:13px;color:var(--gray-400)">No skills added yet</span>
            <?php else: ?>
            <?php foreach ($skills_arr as $skill): ?>
            <span class="skill-tag"><?= clean($skill) ?></span>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card">
            <h2 style="font-size:16px;font-weight:600;margin-bottom:16px">Account info</h2>
            <div style="font-size:13px;display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--gray-500)">Student ID</span>
                    <span style="font-weight:500"><?= clean($student['student_id']) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--gray-500)">Member since</span>
                    <span><?= date('M Y', strtotime($student['created_at'])) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--gray-500)">Department</span>
                    <span><?= clean($student['department']) ?></span>
                </div>
            </div>
        </div>

        <div class="card">
            <h2 style="font-size:16px;font-weight:600;margin-bottom:16px">Active projects</h2>
            <?php if (empty($active_projects)): ?>
            <div class="empty-state"><p>No active projects yet</p></div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:8px">
            <?php foreach ($active_projects as $p): ?>
<div style="display:flex;justify-content:space-between;align-items:center;font-size:13px;padding:6px 0;border-bottom:1px solid var(--gray-100)">
    <div>
        <span style="font-weight:500"><?= clean($p['title']) ?></span>
        <span style="font-size:11px;color:var(--gray-400);margin-left:6px">
            <?= $p['role'] === 'owner' ? 'Owner' : 'Member' ?>
        </span>
    </div>
    <span class="badge <?= $p['status'] === 'In Progress' ? 'badge-warning' : 'badge-gray' ?>">
        <?= clean($p['status']) ?>
    </span>
</div>
<?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>