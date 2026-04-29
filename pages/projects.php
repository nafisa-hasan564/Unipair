<?php
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$sid = $_SESSION['student_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'apply') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect('/unipair/pages/projects.php');
    }

    $project_id = (int)($_POST['project_id'] ?? 0);
    $message    = clean($_POST['message'] ?? '');

    
    $stmt = $pdo->prepare("SELECT owner_id FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();

    if (!$project) {
        setFlash('error', 'Project not found.');
        redirect('/unipair/pages/projects.php');
    }

    if ($project['owner_id'] === $sid) {
        setFlash('error', 'You cannot apply to your own project.');
        redirect('/unipair/pages/projects.php');
    }

    
    $stmt = $pdo->prepare("SELECT id FROM applications WHERE project_id = ? AND student_id = ?");
    $stmt->execute([$project_id, $sid]);
    if ($stmt->fetch()) {
        setFlash('error', 'You have already applied to this project.');
        redirect('/unipair/pages/projects.php');
    }

    
    $stmt = $pdo->prepare("
        SELECT p.max_members, COUNT(a.id) as accepted_count
        FROM projects p
        LEFT JOIN applications a ON p.id = a.project_id AND a.status = 'Accepted'
        WHERE p.id = ?
        GROUP BY p.id
    ");
    $stmt->execute([$project_id]);
    $info = $stmt->fetch();
    if ($info && $info['accepted_count'] >= $info['max_members']) {
        setFlash('error', 'This project team is already full.');
        redirect('/unipair/pages/projects.php');
    }

    $stmt = $pdo->prepare("INSERT INTO applications (project_id, student_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$project_id, $sid, $message]);
    setFlash('success', 'Application sent successfully!');
    redirect('/unipair/pages/projects.php');
}


$stmt = $pdo->prepare("
    SELECT 
        p.*,
        s.full_name   AS owner_name,
        s.student_id  AS owner_student_id,
        COUNT(DISTINCT CASE WHEN a.status = 'Accepted' THEN a.id END) AS accepted_count,
        MAX(CASE WHEN a.student_id = ? AND a.status != 'Rejected' THEN 1 ELSE 0 END) AS already_applied
    FROM projects p
    JOIN students s ON p.owner_id = s.id
    LEFT JOIN applications a ON p.id = a.project_id
    WHERE p.owner_id != ?
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$stmt->execute([$sid, $sid]);
$projects = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Browse Projects</h1>
    <p>Find a project that matches your skills and interests</p>
</div>


<div style="display:flex;gap:12px;align-items:center;margin-bottom:24px;flex-wrap:wrap">
    <div class="search-bar-wrap" style="flex:1;min-width:260px;margin-bottom:0">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" id="projectSearch" class="search-input" placeholder="Search by title or skill...">
    </div>

    <select id="typeFilter" class="form-select" style="width:160px">
        <option value="">All types</option>
        <option value="Class">Class</option>
        <option value="Competition">Competition</option>
        <option value="Personal">Personal</option>
    </select>

    <select id="statusFilter" class="form-select" style="width:160px">
        <option value="">All statuses</option>
        <option value="Idea">Idea</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>
</div>


<p id="resultsCount" style="font-size:13px;color:var(--gray-500);margin-bottom:20px">
    <?= count($projects) ?> project<?= count($projects) !== 1 ? 's' : '' ?> found
</p>


<?php if (empty($projects)): ?>
<div class="empty-state" style="padding:80px 24px">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
    </svg>
    <p>No projects available right now. Check back soon or <a href="/unipair/pages/my-projects.php?tab=create">create your own</a>.</p>
</div>
<?php else: ?>

<div class="projects-grid" id="projectsGrid">
    <?php foreach ($projects as $p):
        $skills_arr = array_filter(array_map('trim', explode(',', $p['required_skills'] ?? '')));
        $spots_left  = $p['max_members'] - $p['accepted_count'];
        $is_full     = $spots_left <= 0;
        $search_data = strtolower($p['title'] . ' ' . $p['required_skills'] . ' ' . $p['project_type']);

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
    <div class="project-card-wrapper"
         data-type="<?= $p['project_type'] ?>"
         data-status="<?= $p['status'] ?>">
        <div class="project-card"
             data-searchable="<?= htmlspecialchars($search_data) ?>">

            
            <div class="project-card-header">
                <div>
                    <h3 class="project-title"><?= clean($p['title']) ?></h3>
                    <div class="project-meta" style="margin-top:5px">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <?= clean($p['owner_name']) ?>
                        <span style="color:var(--gray-300)">·</span>
                        <?= clean($p['owner_student_id']) ?>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;align-items:flex-end;flex-shrink:0">
                    <span class="badge <?= $type_badge ?>"><?= clean($p['project_type']) ?></span>
                    <span class="badge <?= $status_badge ?>"><?= clean($p['status']) ?></span>
                </div>
            </div>

            
            <p class="project-desc"><?= clean($p['description']) ?></p>

            
            <?php if (!empty($skills_arr)): ?>
            <div class="skills-list">
                <?php foreach ($skills_arr as $skill): ?>
                <span class="skill-tag"><?= clean($skill) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Footer -->
            <div class="project-footer">
                <div style="font-size:12px;color:var(--gray-500);display:flex;align-items:center;gap:4px">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <?php if ($is_full): ?>
                        <span style="color:var(--danger)">Team full</span>
                    <?php else: ?>
                        <?= $spots_left ?> spot<?= $spots_left !== 1 ? 's' : '' ?> left of <?= $p['max_members'] ?>
                    <?php endif; ?>
                </div>

                <?php if ($p['already_applied']): ?>
                    <span class="badge badge-warning">Applied</span>
                <?php elseif ($is_full): ?>
                    <button class="btn btn-secondary btn-sm" disabled style="opacity:0.5;cursor:not-allowed">Full</button>
                <?php else: ?>
                    <button class="btn btn-primary btn-sm open-apply-modal"
                        data-project-id="<?= $p['id'] ?>"
                        data-project-title="<?= htmlspecialchars($p['title']) ?>">
                        Apply
                    </button>
                <?php endif; ?>
            </div>

        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Apply Modal -->
<div id="applyModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:999;align-items:center;justify-content:center">
    <div style="background:var(--white);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:440px;margin:0 20px;box-shadow:0 20px 40px rgba(0,0,0,0.15)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h2 style="font-size:17px;font-weight:600" id="modalTitle">Apply to project</h2>
            <button id="closeModal" style="background:none;border:none;cursor:pointer;color:var(--gray-400);font-size:20px;line-height:1;padding:4px">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            <input type="hidden" name="action" value="apply">
            <input type="hidden" name="project_id" id="modalProjectId">
            <div class="form-group">
                <label class="form-label">Message <span style="color:var(--gray-400);font-weight:400">(optional)</span></label>
                <textarea name="message" class="form-textarea" placeholder="Tell the owner why you'd be a good fit..." style="min-height:120px"></textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:4px">
                <button type="button" id="cancelModal" class="btn btn-secondary" style="flex:1;justify-content:center">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">Send application</button>
            </div>
        </form>
    </div>
</div>

<script>

const modal      = document.getElementById('applyModal');
const modalTitle = document.getElementById('modalTitle');
const modalProjId = document.getElementById('modalProjectId');

document.querySelectorAll('.open-apply-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        modalProjId.value  = btn.dataset.projectId;
        modalTitle.textContent = 'Apply to: ' + btn.dataset.projectTitle;
        modal.style.display = 'flex';
    });
});

document.getElementById('closeModal').addEventListener('click', () => modal.style.display = 'none');
document.getElementById('cancelModal').addEventListener('click', () => modal.style.display = 'none');
modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });


const typeFilter   = document.getElementById('typeFilter');
const statusFilter = document.getElementById('statusFilter');
const searchInput  = document.getElementById('projectSearch');
const resultsCount = document.getElementById('resultsCount');

function applyFilters() {
    const query  = searchInput.value.toLowerCase().trim();
    const type   = typeFilter.value;
    const status = statusFilter.value;
    const wrappers = document.querySelectorAll('.project-card-wrapper');
    let visible = 0;

    wrappers.forEach(wrapper => {
        const card       = wrapper.querySelector('.project-card');
        const searchable = card.getAttribute('data-searchable');
        const cardType   = wrapper.dataset.type;
        const cardStatus = wrapper.dataset.status;

        const matchesSearch = !query  || searchable.includes(query);
        const matchesType   = !type   || cardType   === type;
        const matchesStatus = !status || cardStatus === status;

        const show = matchesSearch && matchesType && matchesStatus;
        wrapper.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    resultsCount.textContent = visible + ' project' + (visible !== 1 ? 's' : '') + ' found';
}

typeFilter.addEventListener('change', applyFilters);
statusFilter.addEventListener('change', applyFilters);
searchInput.addEventListener('input', applyFilters);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>