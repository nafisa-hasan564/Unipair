<?php
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$sid        = $_SESSION['student_id'];
$project_id = (int)($_GET['id'] ?? 0);

if (!$project_id) {
    setFlash('error', 'Project not found.');
    redirect('/unipair/pages/my-projects.php');
}


$stmt = $pdo->prepare("SELECT p.*, s.full_name AS owner_name FROM projects p JOIN students s ON p.owner_id = s.id WHERE p.id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch();

if (!$project) {
    setFlash('error', 'Project not found.');
    redirect('/unipair/pages/my-projects.php');
}


$is_owner = ($project['owner_id'] === $sid);

$stmt = $pdo->prepare("SELECT id FROM applications WHERE project_id = ? AND student_id = ? AND status = 'Accepted'");
$stmt->execute([$project_id, $sid]);
$is_member = (bool)$stmt->fetch();

if (!$is_owner && !$is_member) {
    setFlash('error', 'You do not have access to this project board.');
    redirect('/unipair/pages/my-projects.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'post_notice') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect("/unipair/pages/project-board.php?id=$project_id");
    }
    if (!$is_owner) {
        setFlash('error', 'Only the project owner can post notices.');
        redirect("/unipair/pages/project-board.php?id=$project_id");
    }

    $content = trim(clean($_POST['content'] ?? ''));
    if (!$content) {
        setFlash('error', 'Notice cannot be empty.');
        redirect("/unipair/pages/project-board.php?id=$project_id");
    }
    if (strlen($content) > 500) {
        setFlash('error', 'Notice must be under 500 characters.');
        redirect("/unipair/pages/project-board.php?id=$project_id");
    }

    $stmt = $pdo->prepare("INSERT INTO notices (project_id, student_id, content) VALUES (?, ?, ?)");
    $stmt->execute([$project_id, $sid, $content]);
    redirect("/unipair/pages/project-board.php?id=$project_id");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_notice') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
        redirect("/unipair/pages/project-board.php?id=$project_id");
    }

    $notice_id = (int)($_POST['notice_id'] ?? 0);
    if ($is_owner) {
        $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ? AND project_id = ?");
        $stmt->execute([$notice_id, $project_id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ? AND student_id = ? AND project_id = ?");
        $stmt->execute([$notice_id, $sid, $project_id]);
    }
    redirect("/unipair/pages/project-board.php?id=$project_id");
}


$stmt = $pdo->prepare("
    SELECT s.full_name, s.student_id AS s_id, s.department, s.skills
    FROM applications a
    JOIN students s ON a.student_id = s.id
    WHERE a.project_id = ? AND a.status = 'Accepted'
");
$stmt->execute([$project_id]);
$members = $stmt->fetchAll();


$stmt = $pdo->prepare("SELECT full_name, student_id, department, skills FROM students WHERE id = ?");
$stmt->execute([$project['owner_id']]);
$owner_info = $stmt->fetch();


$stmt = $pdo->prepare("
    SELECT n.*, s.full_name, s.student_id AS s_id
    FROM notices n
    JOIN students s ON n.student_id = s.id
    WHERE n.project_id = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$project_id]);
$notices = $stmt->fetchAll();

$status_badge = match($project['status']) {
    'In Progress' => 'badge-warning',
    'Completed'   => 'badge-success',
    default       => 'badge-gray',
};
$skills_arr = array_filter(array_map('trim', explode(',', $project['required_skills'] ?? '')));
?>


<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:32px;flex-wrap:wrap">
    <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap">
            <a href="/unipair/pages/my-projects.php" style="font-size:13px;color:var(--gray-400);text-decoration:none">
                ← My Projects
            </a>
        </div>
        <h1 style="font-size:24px;font-weight:600;letter-spacing:-0.4px;margin-bottom:6px">
            <?= clean($project['title']) ?>
        </h1>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <span class="badge badge-gray"><?= clean($project['project_type']) ?></span>
            <span class="badge <?= $status_badge ?>"><?= clean($project['status']) ?></span>
            <?php if ($is_owner): ?>
            <span class="badge badge-black">You own this</span>
            <?php else: ?>
            <span class="badge badge-success">Team member</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start">

   
    <div style="display:flex;flex-direction:column;gap:16px">

        <?php if ($is_owner): ?>
<div class="card">
    <h2 style="font-size:15px;font-weight:600;margin-bottom:14px">Post a notice</h2>
    
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                <input type="hidden" name="action" value="post_notice">
                <div style="position:relative">
                    <textarea
                        name="content"
                        id="noticeContent"
                        class="form-textarea"
                        placeholder="Share an update, a link, a meeting time, a task — anything the team should know..."
                        style="min-height:90px;padding-right:80px;resize:none"
                        maxlength="500"
                        oninput="document.getElementById('charCount').textContent = 500 - this.value.length"></textarea>
                    <span id="charCount"
                        style="position:absolute;bottom:10px;right:12px;font-size:11px;color:var(--gray-400)">
                        500
                    </span>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px">
                    <button type="submit" class="btn btn-primary btn-sm">Post notice</button>
                </div>
            </form>
        </div>

        <?php else: ?>
<div class="card" style="background:var(--gray-50);border-style:dashed">
    <p style="font-size:13px;color:var(--gray-500);text-align:center;padding:8px 0">
        Only the project owner can post notices. Check here for updates from your team lead.
    </p>
</div>
<?php endif; ?>

       
        <?php if (empty($notices)): ?>
        <div class="empty-state" style="padding:48px 24px">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 10px;display:block;opacity:0.3">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <p>No notices yet. Post the first one to get the team started.</p>
        </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:10px">
            <?php foreach ($notices as $n):
                $is_mine = ($n['student_id'] === $sid);
            ?>
            <div class="card" style="padding:16px 20px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:10px">
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="user-avatar" style="width:28px;height:28px;font-size:11px;flex-shrink:0">
                            <?= strtoupper(substr($n['full_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <span style="font-size:13px;font-weight:500"><?= clean($n['full_name']) ?></span>
                            <span style="font-size:11px;color:var(--gray-400);margin-left:6px"><?= clean($n['s_id']) ?></span>
                            <?php if ($n['student_id'] === $project['owner_id']): ?>
                            <span class="badge badge-black" style="margin-left:4px;font-size:10px">Owner</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
                        <span style="font-size:11px;color:var(--gray-400)">
                            <?php
                                $ts  = strtotime($n['created_at']);
                                $now = time();
                                $diff = $now - $ts;
                                if ($diff < 60)          echo 'Just now';
                                elseif ($diff < 3600)    echo floor($diff/60) . 'm ago';
                                elseif ($diff < 86400)   echo floor($diff/3600) . 'h ago';
                                elseif ($diff < 604800)  echo floor($diff/86400) . 'd ago';
                                else                     echo date('M j', $ts);
                            ?>
                        </span>
                        <?php if ($is_mine || $is_owner): ?>
                        <form method="POST" onsubmit="return confirm('Delete this notice?')" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                            <input type="hidden" name="action" value="delete_notice">
                            <input type="hidden" name="notice_id" value="<?= $n['id'] ?>">
                            <button type="submit"
                                style="background:none;border:none;cursor:pointer;color:var(--gray-300);font-size:14px;padding:2px 4px;line-height:1;transition:color 0.15s"
                                onmouseover="this.style.color='var(--danger)'"
                                onmouseout="this.style.color='var(--gray-300)'">✕</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <p style="font-size:14px;color:var(--gray-700);line-height:1.65;white-space:pre-wrap;word-break:break-word"><?= clean($n['content']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>

   
    <div style="display:flex;flex-direction:column;gap:16px">

        
        <div class="card">
            <h2 style="font-size:14px;font-weight:600;margin-bottom:12px;color:var(--gray-600)">About this project</h2>
            <p style="font-size:13px;color:var(--gray-600);line-height:1.65;margin-bottom:14px">
                <?= clean($project['description']) ?>
            </p>
            <?php if (!empty($skills_arr)): ?>
            <div class="skills-list">
                <?php foreach ($skills_arr as $skill): ?>
                <span class="skill-tag"><?= clean($skill) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

       
        <div class="card">
            <h2 style="font-size:14px;font-weight:600;margin-bottom:14px;color:var(--gray-600)">
                Team
                <span style="color:var(--gray-400);font-weight:400;margin-left:4px">
                    (<?= count($members) + 1 ?>/<?= $project['max_members'] ?>)
                </span>
            </h2>
            <div style="display:flex;flex-direction:column;gap:10px">

                
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--gray-50);border-radius:var(--radius)">
                    <div class="user-avatar" style="width:32px;height:32px;font-size:12px;flex-shrink:0">
                        <?= strtoupper(substr($owner_info['full_name'], 0, 1)) ?>
                    </div>
                    <div style="flex:1;overflow:hidden">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?= clean($owner_info['full_name']) ?>
                            <?php if ($project['owner_id'] === $sid): ?>
                            <span style="font-size:11px;color:var(--gray-400)">(you)</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= clean($owner_info['student_id']) ?></div>
                    </div>
                    <span class="badge badge-black" style="font-size:10px;flex-shrink:0">Owner</span>
                </div>

                
                <?php foreach ($members as $m): ?>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--gray-50);border-radius:var(--radius)">
                    <div class="user-avatar" style="width:32px;height:32px;font-size:12px;flex-shrink:0">
                        <?= strtoupper(substr($m['full_name'], 0, 1)) ?>
                    </div>
                    <div style="flex:1;overflow:hidden">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?= clean($m['full_name']) ?>
                            <?php if ($m['s_id'] === $_SESSION['student_name'] ?? ''): ?>
                            <span style="font-size:11px;color:var(--gray-400)">(you)</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= clean($m['s_id']) ?></div>
                    </div>
                    <span class="badge badge-success" style="font-size:10px;flex-shrink:0">Member</span>
                </div>
                <?php endforeach; ?>

                <?php
                $spots = $project['max_members'] - count($members) - 1;
                if ($spots > 0):
                ?>
                <div style="font-size:12px;color:var(--gray-400);text-align:center;padding:6px">
                    <?= $spots ?> open spot<?= $spots > 1 ? 's' : '' ?> remaining
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>