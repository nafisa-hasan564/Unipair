<?php
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$sid = $_SESSION['student_id'];
$errors = [];

// ── Handle create project ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } else {
        $title      = clean($_POST['title'] ?? '');
        $description = clean($_POST['description'] ?? '');
        $req_skills = clean($_POST['required_skills'] ?? '');
        $type       = clean($_POST['project_type'] ?? '');
        $max_members = (int)($_POST['max_members'] ?? 2);

        if (!$title)       $errors[] = 'Project title is required.';
        if (!$description) $errors[] = 'Description is required.';
        if (!in_array($type, ['Class','Competition','Personal'])) $errors[] = 'Select a valid project type.';
        if ($max_members < 1 || $max_members > 10) $errors[] = 'Max members must be between 1 and 10.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO projects (owner_id, title, description, required_skills, project_type, max_members) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$sid, $title, $description, $req_skills, $type, $max_members]);
            setFlash('success', 'Project created successfully!');
            redirect('/unipair/pages/my-projects.php?tab=created');
        }
    }
}

// ── Handle edit project ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/pages/my-projects.php?tab=created');
    }

    $project_id  = (int)($_POST['project_id'] ?? 0);
    $title       = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $req_skills  = clean($_POST['required_skills'] ?? '');
    $type        = clean($_POST['project_type'] ?? '');
    $max_members = (int)($_POST['max_members'] ?? 2);
    $status      = clean($_POST['status'] ?? '');

    // Verify ownership
    $stmt = $pdo->prepare("SELECT id FROM projects WHERE id = ? AND owner_id = ?");
    $stmt->execute([$project_id, $sid]);
    if (!$stmt->fetch()) {
        setFlash('error', 'Project not found.');
        redirect('/unipair/pages/my-projects.php?tab=created');
    }

    $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, required_skills=?, project_type=?, max_members=?, status=? WHERE id=? AND owner_id=?");
    $stmt->execute([$title, $description, $req_skills, $type, $max_members, $status, $project_id, $sid]);
    setFlash('success', 'Project updated.');
    redirect('/unipair/pages/my-projects.php?tab=created');
}

// ── Handle delete project ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_project') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/pages/my-projects.php?tab=created');
    }
    $project_id = (int)($_POST['project_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ? AND owner_id = ?");
    $stmt->execute([$project_id, $sid]);
    setFlash('success', 'Project deleted.');
    redirect('/unipair/pages/my-projects.php?tab=created');
}

// ── Handle accept / reject applicant ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['accept','reject'])) {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/pages/my-projects.php?tab=created');
    }
    $app_id     = (int)($_POST['app_id'] ?? 0);
    $project_id = (int)($_POST['project_id'] ?? 0);
    $new_status = $_POST['action'] === 'accept' ? 'Accepted' : 'Rejected';

    // Verify the project belongs to current user
    $stmt = $pdo->prepare("SELECT p.id, p.max_members FROM projects p JOIN applications a ON p.id = a.project_id WHERE a.id = ? AND p.owner_id = ?");
    $stmt->execute([$app_id, $sid]);
    $check = $stmt->fetch();

    if (!$check) {
        setFlash('error', 'Application not found.');
        redirect('/unipair/pages/my-projects.php?tab=created');
    }

    // If accepting — check team not already full
    if ($new_status === 'Accepted') {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE project_id = ? AND status = 'Accepted'");
        $stmt->execute([$check['id']]);
        if ($stmt->fetchColumn() >= $check['max_members']) {
            setFlash('error', 'Team is already full. Increase max members first.');
            redirect('/unipair/pages/my-projects.php?tab=created');
        }
    }

    $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $app_id]);
    setFlash('success', 'Application ' . strtolower($new_status) . '.');
    redirect('/unipair/pages/my-projects.php?tab=created');
}

// ── Fetch data ────────────────────────────────────────────────────
// My created projects with applicant counts
$stmt = $pdo->prepare("
    SELECT p.*,
        COUNT(DISTINCT a.id) AS total_applicants,
        COUNT(DISTINCT CASE WHEN a.status = 'Accepted' THEN a.id END) AS accepted_count,
        COUNT(DISTINCT CASE WHEN a.status = 'Pending' THEN a.id END) AS pending_count
    FROM projects p
    LEFT JOIN applications a ON p.id = a.project_id
    WHERE p.owner_id = ?
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$stmt->execute([$sid]);
$my_projects = $stmt->fetchAll();

// Applications I sent
$stmt = $pdo->prepare("
    SELECT a.*, p.title, p.project_type, p.status AS project_status,
           s.full_name AS owner_name, s.student_id AS owner_sid
    FROM applications a
    JOIN projects p ON a.project_id = p.id
    JOIN students s ON p.owner_id = s.id
    WHERE a.student_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$sid]);
$my_applications = $stmt->fetchAll();

// Projects I joined (accepted applications)
$stmt = $pdo->prepare("
    SELECT p.*, s.full_name AS owner_name, s.student_id AS owner_sid
    FROM applications a
    JOIN projects p ON a.project_id = p.id
    JOIN students s ON p.owner_id = s.id
    WHERE a.student_id = ? AND a.status = 'Accepted'
    ORDER BY a.applied_at DESC
");
$stmt->execute([$sid]);
$joined_projects = $stmt->fetchAll();

// Active tab
$active_tab = $_GET['tab'] ?? 'created';
?>

<div class="page-header">
    <h1>My Projects</h1>
    <p>Manage everything you've created, applied to, or joined</p>
</div>

<div class="tabs">
    <button class="tab-btn <?= $active_tab === 'created' ? 'active' : '' ?>" data-tab="tab-created">
        Created
        <?php if (count($my_projects) > 0): ?>
        <span class="badge badge-gray" style="margin-left:6px"><?= count($my_projects) ?></span>
        <?php endif; ?>
    </button>
    <button class="tab-btn <?= $active_tab === 'applied' ? 'active' : '' ?>" data-tab="tab-applied">
        Applied
        <?php if (count($my_applications) > 0): ?>
        <span class="badge badge-gray" style="margin-left:6px"><?= count($my_applications) ?></span>
        <?php endif; ?>
    </button>
    <button class="tab-btn <?= $active_tab === 'joined' ? 'active' : '' ?>" data-tab="tab-joined">
        Joined
        <?php if (count($joined_projects) > 0): ?>
        <span class="badge badge-gray" style="margin-left:6px"><?= count($joined_projects) ?></span>
        <?php endif; ?>
    </button>
    <button class="tab-btn <?= $active_tab === 'create' ? 'active' : '' ?>" data-tab="tab-create">
        + New project
    </button>
</div>


<!-- ── TAB: Created projects ──────────────────────────────────── -->
<div id="tab-created" class="tab-panel <?= $active_tab === 'created' ? 'active' : '' ?>">
    <?php if (empty($my_projects)): ?>
    <div class="empty-state" style="padding:60px">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
        </svg>
        <p>You haven't created any projects yet.</p>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:16px">
        <?php foreach ($my_projects as $p):
            $skills_arr = array_filter(array_map('trim', explode(',', $p['required_skills'] ?? '')));
            $status_badge = match($p['status']) {
                'In Progress' => 'badge-warning',
                'Completed'   => 'badge-success',
                default       => 'badge-gray',
            };
        ?>
        <div class="card" style="gap:0">
            <!-- Project header row -->
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div style="flex:1">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                        <h3 style="font-size:15px;font-weight:600"><?= clean($p['title']) ?></h3>
                        <span class="badge badge-gray"><?= clean($p['project_type']) ?></span>
                        <span class="badge <?= $status_badge ?>"><?= clean($p['status']) ?></span>
                    </div>
                    <p style="font-size:13px;color:var(--gray-500);line-height:1.5;margin-bottom:10px"><?= clean($p['description']) ?></p>
                    <div class="skills-list" style="margin-bottom:10px">
                        <?php foreach ($skills_arr as $skill): ?>
                        <span class="skill-tag"><?= clean($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div style="font-size:12px;color:var(--gray-400);display:flex;gap:16px;flex-wrap:wrap">
                        <span>👥 <?= $p['accepted_count'] ?>/<?= $p['max_members'] ?> members</span>
                        <span>📋 <?= $p['pending_count'] ?> pending</span>
                        <span>Created <?= date('M j, Y', strtotime($p['created_at'])) ?></span>
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-shrink:0">
                <a href="/unipair/pages/project-board.php?id=<?= $p['id'] ?>"
   class="btn btn-secondary btn-sm">
    Board
</a>
                    <button class="btn btn-secondary btn-sm open-edit-modal"
                        data-id="<?= $p['id'] ?>"
                        data-title="<?= htmlspecialchars($p['title']) ?>"
                        data-description="<?= htmlspecialchars($p['description']) ?>"
                        data-skills="<?= htmlspecialchars($p['required_skills']) ?>"
                        data-type="<?= $p['project_type'] ?>"
                        data-max="<?= $p['max_members'] ?>"
                        data-status="<?= $p['status'] ?>">
                        Edit
                    </button>
                    <form method="POST" style="display:inline" onsubmit="return confirmDelete('Delete this project and all its applications?')">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                        <input type="hidden" name="action" value="delete_project">
                        <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>

            <!-- Applicants section -->
            <?php
            $stmt2 = $pdo->prepare("
                SELECT a.*, s.full_name, s.student_id AS s_id, s.department, s.skills
                FROM applications a
                JOIN students s ON a.student_id = s.id
                WHERE a.project_id = ?
                ORDER BY FIELD(a.status,'Pending','Accepted','Rejected'), a.applied_at ASC
            ");
            $stmt2->execute([$p['id']]);
            $applicants = $stmt2->fetchAll();
            ?>

            <?php if (!empty($applicants)): ?>
            <div class="divider"></div>
            <div style="font-size:13px;font-weight:500;margin-bottom:10px;color:var(--gray-600)">
                Applicants (<?= count($applicants) ?>)
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <?php foreach ($applicants as $app):
                    $app_badge = match($app['status']) {
                        'Accepted' => 'badge-success',
                        'Rejected' => 'badge-danger',
                        default    => 'badge-warning',
                    };
                ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius);gap:12px;flex-wrap:wrap">
                    <div style="flex:1">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px">
                            <span style="font-size:13px;font-weight:500"><?= clean($app['full_name']) ?></span>
                            <span style="font-size:12px;color:var(--gray-400)"><?= clean($app['s_id']) ?></span>
                            <span class="badge <?= $app_badge ?>"><?= $app['status'] ?></span>
                        </div>
                        <div style="font-size:12px;color:var(--gray-500)"><?= clean($app['department']) ?></div>
                        <?php if ($app['message']): ?>
                        <div style="font-size:12px;color:var(--gray-600);margin-top:4px;font-style:italic">"<?= clean($app['message']) ?>"</div>
                        <?php endif; ?>
                    </div>
                    <?php if ($app['status'] === 'Pending'): ?>
                    <div style="display:flex;gap:6px;flex-shrink:0">
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                            <input type="hidden" name="action" value="accept">
                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                            <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-success btn-sm">Accept</button>
                        </form>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                            <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>


<!-- ── TAB: Applied projects ──────────────────────────────────── -->
<div id="tab-applied" class="tab-panel <?= $active_tab === 'applied' ? 'active' : '' ?>">
    <?php if (empty($my_applications)): ?>
    <div class="empty-state" style="padding:60px">
        <p>You haven't applied to any projects yet. <a href="/unipair/pages/projects.php">Browse projects →</a></p>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:12px">
        <?php foreach ($my_applications as $app):
            $app_badge = match($app['status']) {
                'Accepted' => 'badge-success',
                'Rejected' => 'badge-danger',
                default    => 'badge-warning',
            };
            $status_badge = match($app['project_status']) {
                'In Progress' => 'badge-warning',
                'Completed'   => 'badge-success',
                default       => 'badge-gray',
            };
        ?>
        <div class="card" style="padding:18px 22px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div style="flex:1">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                        <h3 style="font-size:14px;font-weight:600"><?= clean($app['title']) ?></h3>
                        <span class="badge badge-gray"><?= clean($app['project_type']) ?></span>
                        <span class="badge <?= $status_badge ?>"><?= clean($app['project_status']) ?></span>
                    </div>
                    <div style="font-size:12px;color:var(--gray-500)">
                        Owner: <?= clean($app['owner_name']) ?> · <?= clean($app['owner_sid']) ?>
                    </div>
                    <?php if ($app['message']): ?>
                    <div style="font-size:12px;color:var(--gray-600);margin-top:6px;font-style:italic">"<?= clean($app['message']) ?>"</div>
                    <?php endif; ?>
                    <div style="font-size:11px;color:var(--gray-400);margin-top:6px">
                        Applied <?= date('M j, Y', strtotime($app['applied_at'])) ?>
                    </div>
                </div>
                <span class="badge <?= $app_badge ?>" style="flex-shrink:0"><?= $app['status'] ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>


<!-- ── TAB: Joined projects ───────────────────────────────────── -->
<div id="tab-joined" class="tab-panel <?= $active_tab === 'joined' ? 'active' : '' ?>">
    <?php if (empty($joined_projects)): ?>
    <div class="empty-state" style="padding:60px">
        <p>You haven't joined any teams yet. <a href="/unipair/pages/projects.php">Browse projects →</a></p>
    </div>
    <?php else: ?>
    <div class="projects-grid">
        <?php foreach ($joined_projects as $p):
            $skills_arr = array_filter(array_map('trim', explode(',', $p['required_skills'] ?? '')));
            $status_badge = match($p['status']) {
                'In Progress' => 'badge-warning',
                'Completed'   => 'badge-success',
                default       => 'badge-gray',
            };
        ?>
        <div class="project-card">
            <div class="project-card-header">
                <div>
                    <h3 class="project-title"><?= clean($p['title']) ?></h3>
                    <div class="project-meta" style="margin-top:5px">
                        Owner: <?= clean($p['owner_name']) ?>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;align-items:flex-end">
                    <span class="badge badge-gray"><?= clean($p['project_type']) ?></span>
                    <span class="badge <?= $status_badge ?>"><?= clean($p['status']) ?></span>
                </div>
            </div>
            <p class="project-desc"><?= clean($p['description']) ?></p>
            <div class="skills-list">
                <?php foreach ($skills_arr as $skill): ?>
                <span class="skill-tag"><?= clean($skill) ?></span>
                <?php endforeach; ?>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:auto">
    <div style="font-size:12px;color:var(--gray-400)">
        Max team: <?= $p['max_members'] ?> members
    </div>
    <a href="/unipair/pages/project-board.php?id=<?= $p['id'] ?>"
       class="btn btn-primary btn-sm">
        Open board
    </a>
</div>
            <div style="font-size:12px;color:var(--gray-400)">
                Max team: <?= $p['max_members'] ?> members
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>


<!-- ── TAB: Create project ────────────────────────────────────── -->
<div id="tab-create" class="tab-panel <?= $active_tab === 'create' ? 'active' : '' ?>">
    <div class="card" style="max-width:600px">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:20px">Create a new project</h2>

        <?php if (!empty($errors)): ?>
        <div class="flash flash-error">
            <?php foreach ($errors as $e): ?><div><?= clean($e) ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            <input type="hidden" name="action" value="create">

            <div class="form-group">
                <label class="form-label">Project title</label>
                <input type="text" name="title" class="form-input" placeholder="e.g. AI Exam Prep Chatbot" value="<?= clean($_POST['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-textarea" placeholder="What is this project about? What will the team build?" required><?= clean($_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Required skills <span style="color:var(--gray-400);font-weight:400">(comma separated)</span></label>
                <input type="text" name="required_skills" class="form-input" placeholder="e.g. Python, React, Figma" value="<?= clean($_POST['required_skills'] ?? '') ?>">
            </div>

            <div class="two-col">
                <div class="form-group">
                    <label class="form-label">Project type</label>
                    <select name="project_type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="Class"       <?= (($_POST['project_type'] ?? '') === 'Class')       ? 'selected' : '' ?>>Class</option>
                        <option value="Competition" <?= (($_POST['project_type'] ?? '') === 'Competition') ? 'selected' : '' ?>>Competition</option>
                        <option value="Personal"    <?= (($_POST['project_type'] ?? '') === 'Personal')    ? 'selected' : '' ?>>Personal</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Max team members</label>
                    <select name="max_members" class="form-select">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($_POST['max_members']) && $_POST['max_members'] == $i) ? 'selected' : ($i === 3 ? 'selected' : '') ?>><?= $i ?> member<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Create project</button>
                <button type="reset" class="btn btn-secondary">Clear</button>
            </div>
        </form>
    </div>
</div>


<!-- ── Edit Project Modal ─────────────────────────────────────── -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:999;align-items:center;justify-content:center">
    <div style="background:var(--white);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:520px;margin:0 20px;box-shadow:0 20px 40px rgba(0,0,0,0.15);max-height:90vh;overflow-y:auto">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h2 style="font-size:17px;font-weight:600">Edit project</h2>
            <button id="closeEditModal" style="background:none;border:none;cursor:pointer;color:var(--gray-400);font-size:20px;line-height:1;padding:4px">✕</button>
        </div>
        <form method="POST" id="editForm">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="project_id" id="editProjectId">

            <div class="form-group">
                <label class="form-label">Project title</label>
                <input type="text" name="title" id="editTitle" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="editDescription" class="form-textarea" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Required skills</label>
                <input type="text" name="required_skills" id="editSkills" class="form-input">
            </div>
            <div class="two-col">
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="project_type" id="editType" class="form-select">
                        <option value="Class">Class</option>
                        <option value="Competition">Competition</option>
                        <option value="Personal">Personal</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Max members</label>
                    <select name="max_members" id="editMax" class="form-select">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?> member<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="editStatus" class="form-select">
                    <option value="Idea">Idea</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;margin-top:4px">
                <button type="button" id="cancelEditModal" class="btn btn-secondary" style="flex:1;justify-content:center">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">Save changes</button>
            </div>
        </form>
    </div>
</div>

<script>
// Edit modal population
const editModal = document.getElementById('editModal');
document.querySelectorAll('.open-edit-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('editProjectId').value   = btn.dataset.id;
        document.getElementById('editTitle').value       = btn.dataset.title;
        document.getElementById('editDescription').value = btn.dataset.description;
        document.getElementById('editSkills').value      = btn.dataset.skills;
        document.getElementById('editType').value        = btn.dataset.type;
        document.getElementById('editMax').value         = btn.dataset.max;
        document.getElementById('editStatus').value      = btn.dataset.status;
        editModal.style.display = 'flex';
    });
});
document.getElementById('closeEditModal').addEventListener('click',  () => editModal.style.display = 'none');
document.getElementById('cancelEditModal').addEventListener('click', () => editModal.style.display = 'none');
editModal.addEventListener('click', e => { if (e.target === editModal) editModal.style.display = 'none'; });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
