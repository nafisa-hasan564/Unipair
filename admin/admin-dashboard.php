<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
requireAdminLogin();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_user') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/admin/admin-dashboard.php');
    }
    $user_id = (int)($_POST['user_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$user_id]);
    setFlash('success', 'User deleted successfully.');
    redirect('/unipair/admin/admin-dashboard.php?tab=users');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_project') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/admin/admin-dashboard.php');
    }
    $project_id = (int)($_POST['project_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    setFlash('success', 'Project deleted successfully.');
    redirect('/unipair/admin/admin-dashboard.php?tab=projects');
}


$total_students  = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_projects  = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$total_apps      = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$accepted_apps   = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'Accepted'")->fetchColumn();


$students = $pdo->query("
    SELECT s.*,
        COUNT(DISTINCT p.id)  AS projects_created,
        COUNT(DISTINCT a.id)  AS applications_sent
    FROM students s
    LEFT JOIN projects p ON s.id = p.owner_id
    LEFT JOIN applications a ON s.id = a.student_id
    GROUP BY s.id
    ORDER BY s.created_at DESC
")->fetchAll();


$projects = $pdo->query("
    SELECT p.*,
        s.full_name  AS owner_name,
        s.student_id AS owner_sid,
        COUNT(DISTINCT a.id) AS total_applicants,
        COUNT(DISTINCT CASE WHEN a.status = 'Accepted' THEN a.id END) AS accepted_count
    FROM projects p
    JOIN students s ON p.owner_id = s.id
    LEFT JOIN applications a ON p.id = a.project_id
    GROUP BY p.id
    ORDER BY p.created_at DESC
")->fetchAll();

$active_tab = $_GET['tab'] ?? 'overview';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — UniPair</title>
    <link rel="stylesheet" href="/unipair/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="app-layout">

    
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <span class="logo-icon">𝕹</span>
            <span class="logo-text">UniPair</span>
        </div>

        <nav class="sidebar-nav">
            <a href="?tab=overview"  class="nav-item <?= $active_tab === 'overview'  ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                Overview
            </a>
            <a href="?tab=users" class="nav-item <?= $active_tab === 'users' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                All Users
                <span class="badge badge-gray" style="margin-left:auto"><?= $total_students ?></span>
            </a>
            <a href="?tab=projects" class="nav-item <?= $active_tab === 'projects' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                </svg>
                All Projects
                <span class="badge badge-gray" style="margin-left:auto"><?= $total_projects ?></span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">A</div>
                <div class="user-details">
                    <span class="user-name">Admin</span>
                    <span class="user-id"><?= clean($_SESSION['admin_email']) ?></span>
                </div>
            </div>
            <a href="/unipair/admin/admin-logout.php" class="logout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </a>
        </div>
    </aside>

    
    <main class="main-content">

        <?php if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= clean($flash['message']) ?></div>
        <?php endif; ?>

     


        
        <?php if ($active_tab === 'overview'): ?>

        <div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
            <div class="stat-card">
                <div class="stat-number"><?= $total_students ?></div>
                <div class="stat-label">Total students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_projects ?></div>
                <div class="stat-label">Total projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_apps ?></div>
                <div class="stat-label">Applications sent</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $accepted_apps ?></div>
                <div class="stat-label">Teams formed</div>
            </div>
        </div>

        <div class="two-col" style="margin-top:24px">
            
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <h2 style="font-size:15px;font-weight:600">Recent users</h2>
                    <a href="?tab=users" style="font-size:13px;color:var(--gray-500);text-decoration:none">View all →</a>
                </div>
                <?php foreach (array_slice($students, 0, 5) as $s): ?>
                <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100)">
                    <div class="user-avatar" style="width:30px;height:30px;font-size:12px">
                        <?= strtoupper(substr($s['full_name'], 0, 1)) ?>
                    </div>
                    <div style="flex:1;overflow:hidden">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?= clean($s['full_name']) ?>
                        </div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= clean($s['student_id']) ?></div>
                    </div>
                    <span class="badge badge-gray"><?= $s['projects_created'] ?> projects</span>
                </div>
                <?php endforeach; ?>
            </div>

            
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <h2 style="font-size:15px;font-weight:600">Recent projects</h2>
                    <a href="?tab=projects" style="font-size:13px;color:var(--gray-500);text-decoration:none">View all →</a>
                </div>
                <?php foreach (array_slice($projects, 0, 5) as $p):
                    $status_badge = match($p['status']) {
                        'In Progress' => 'badge-warning',
                        'Completed'   => 'badge-success',
                        default       => 'badge-gray',
                    };
                ?>
                <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100)">
                    <div style="flex:1;overflow:hidden">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?= clean($p['title']) ?>
                        </div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= clean($p['owner_name']) ?></div>
                    </div>
                    <span class="badge <?= $status_badge ?>"><?= clean($p['status']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>


        
        <?php elseif ($active_tab === 'users'): ?>

        
        <div class="search-bar-wrap" style="max-width:420px;margin-bottom:20px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="userSearch" class="search-input" placeholder="Search by name or student ID...">
        </div>

        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Projects</th>
                            <th>Applications</th>
                            <th>Joined</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="usersTable">
                    <?php foreach ($students as $s): ?>
                    <tr class="user-row" data-search="<?= strtolower($s['full_name'] . ' ' . $s['student_id']) ?>">
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div class="user-avatar" style="width:32px;height:32px;font-size:12px;flex-shrink:0">
                                    <?= strtoupper(substr($s['full_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div style="font-size:13px;font-weight:500"><?= clean($s['full_name']) ?></div>
                                    <div style="font-size:11px;color:var(--gray-400)"><?= clean($s['student_id']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px"><?= clean($s['department']) ?></td>
                        <td style="font-size:13px">Sem <?= $s['semester'] ?></td>
                        <td style="font-size:13px"><?= $s['projects_created'] ?></td>
                        <td style="font-size:13px"><?= $s['applications_sent'] ?></td>
                        <td style="font-size:12px;color:var(--gray-400)"><?= date('M j, Y', strtotime($s['created_at'])) ?></td>
                        <td>
                            <form method="POST"
                                onsubmit="return confirmDelete('Delete <?= htmlspecialchars($s['full_name']) ?>? This will also delete all their projects and applications.')">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                                <input type="hidden" name="action"  value="delete_user">
                                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
        document.getElementById('userSearch').addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('.user-row').forEach(row => {
                row.style.display = row.dataset.search.includes(q) ? '' : 'none';
            });
        });
        </script>


        
        <?php elseif ($active_tab === 'projects'): ?>

        
        <div style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap">
            <div class="search-bar-wrap" style="flex:1;min-width:260px;margin-bottom:0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="projectSearch" class="search-input" placeholder="Search by title or owner...">
            </div>
            <select id="projectTypeFilter" class="form-select" style="width:160px">
                <option value="">All types</option>
                <option value="Class">Class</option>
                <option value="Competition">Competition</option>
                <option value="Personal">Personal</option>
            </select>
            <select id="projectStatusFilter" class="form-select" style="width:160px">
                <option value="">All statuses</option>
                <option value="Idea">Idea</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
        </div>

        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Owner</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Team</th>
                            <th>Applicants</th>
                            <th>Created</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="projectsTable">
                    <?php foreach ($projects as $p):
                        $type_badge = match($p['project_type']) {
                            'Competition' => 'badge-blue',
                            'Personal'    => 'badge-gray',
                            default       => 'badge-black',
                        };
                        $status_badge = match($p['status']) {
                            'In Progress' => 'badge-warning',
                            'Completed'   => 'badge-success',
                            default       => 'badge-gray',
                        };
                    ?>
                    <tr class="project-row"
                        data-search="<?= strtolower($p['title'] . ' ' . $p['owner_name']) ?>"
                        data-type="<?= $p['project_type'] ?>"
                        data-status="<?= $p['status'] ?>">
                        <td>
                            <div style="font-size:13px;font-weight:500;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                <?= clean($p['title']) ?>
                            </div>
                            <?php if ($p['required_skills']): ?>
                            <div style="font-size:11px;color:var(--gray-400);margin-top:2px;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                <?= clean($p['required_skills']) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-size:13px"><?= clean($p['owner_name']) ?></div>
                            <div style="font-size:11px;color:var(--gray-400)"><?= clean($p['owner_sid']) ?></div>
                        </td>
                        <td><span class="badge <?= $type_badge ?>"><?= clean($p['project_type']) ?></span></td>
                        <td><span class="badge <?= $status_badge ?>"><?= clean($p['status']) ?></span></td>
                        <td style="font-size:13px"><?= $p['accepted_count'] ?>/<?= $p['max_members'] ?></td>
                        <td style="font-size:13px"><?= $p['total_applicants'] ?></td>
                        <td style="font-size:12px;color:var(--gray-400)"><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                        <td>
                            <form method="POST"
                                onsubmit="return confirmDelete('Delete this project and all its applications?')">
                                <input type="hidden" name="csrf_token"  value="<?= generateCSRF() ?>">
                                <input type="hidden" name="action"     value="delete_project">
                                <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
        function filterProjects() {
            const q      = document.getElementById('projectSearch').value.toLowerCase();
            const type   = document.getElementById('projectTypeFilter').value;
            const status = document.getElementById('projectStatusFilter').value;

            document.querySelectorAll('.project-row').forEach(row => {
                const matchSearch = !q      || row.dataset.search.includes(q);
                const matchType   = !type   || row.dataset.type   === type;
                const matchStatus = !status || row.dataset.status === status;
                row.style.display = (matchSearch && matchType && matchStatus) ? '' : 'none';
            });
        }
        document.getElementById('projectSearch').addEventListener('input', filterProjects);
        document.getElementById('projectTypeFilter').addEventListener('change', filterProjects);
        document.getElementById('projectStatusFilter').addEventListener('change', filterProjects);
        </script>

        <?php endif; ?>

    </main>
</div>

<script src="/unipair/public/js/main.js"></script>
</body>
</html>