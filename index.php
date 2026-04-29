<?php
require_once 'includes/functions.php';
if (isLoggedIn()) redirect('/unipair/pages/dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPair — Find Your Team</title>
    <link rel="stylesheet" href="/unipair/public/css/style.css">
    <link rel="stylesheet" href="/unipair/public/css/landing.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="landing-body">


<nav class="ln-nav" id="lnNav">
    <div class="ln-nav-inner">
        <div class="ln-logo">
            <span class="ln-logo-icon">𝕹</span>
            <span class="ln-logo-text">UniPair</span>
        </div>
        <div class="ln-nav-links">
            <a href="/unipair/pages/login.php"    class="btn btn-secondary btn-sm">Log in</a>
            <a href="/unipair/pages/register.php" class="btn btn-primary   btn-sm">Sign up free</a>
        </div>
    </div>
</nav>


<section class="ln-hero">
    <div class="ln-hero-bg" id="heroBg"></div>
    <div class="ln-hero-overlay"></div>

    <div class="ln-hero-content">
        <div class="ln-hero-badge">
            <span class="ln-badge-dot"></span>
            Built for university students
        </div>
        <h1 class="ln-hero-title">
            Find your team.<br>
            Build something<br>
            <span class="ln-hero-accent">real.</span>
        </h1>
        <p class="ln-hero-sub">
            UniPair connects students with the right teammates
            for class projects, competitions, and personal ideas.
            Post a project or find one that needs your skills.
        </p>
        <div class="ln-hero-cta">
            <a href="/unipair/pages/register.php" class="ln-btn-hero-primary">
                Get started
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
            <a href="/unipair/pages/login.php" class="ln-btn-hero-ghost">
                Log in
            </a>
        </div>
        <div class="ln-hero-stats">
            <div class="ln-hero-stat">
                <span class="ln-stat-num">3</span>
                <span class="ln-stat-label">Project types</span>
            </div>
            <div class="ln-stat-divider"></div>
            <div class="ln-hero-stat">
                <span class="ln-stat-num">10</span>
                <span class="ln-stat-label">Max team size</span>
            </div>
            <div class="ln-stat-divider"></div>
            <div class="ln-hero-stat">
                <span class="ln-stat-num">100%</span>
                <span class="ln-stat-label">Free to use</span>
            </div>
        </div>
    </div>

    <div class="ln-scroll-hint">
        <div class="ln-scroll-line"></div>
        <span></span>
    </div>
</section>


<section class="ln-steps">
    <div class="ln-section-inner">
        <div class="ln-section-label">How it works</div>
        <h2 class="ln-section-title">Three steps to your team</h2>

        <div class="ln-steps-grid">
            <div class="ln-step">
                <div class="ln-step-number">01</div>
                <div class="ln-step-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <h3 class="ln-step-title">Create your profile</h3>
                <p class="ln-step-desc">Register with your Student ID, add your department, semester, and the skills you bring to a team.</p>
            </div>
            <div class="ln-step-connector">
                <svg width="40" height="16" viewBox="0 0 40 16" fill="none">
                    <path d="M0 8 H32 M26 2 L38 8 L26 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="ln-step">
                <div class="ln-step-number">02</div>
                <div class="ln-step-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <h3 class="ln-step-title">Browse or post</h3>
                <p class="ln-step-desc">Search open projects by skill or type, or post your own idea and specify what kind of teammates you need.</p>
            </div>
            <div class="ln-step-connector">
                <svg width="40" height="16" viewBox="0 0 40 16" fill="none">
                    <path d="M0 8 H32 M26 2 L38 8 L26 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="ln-step">
                <div class="ln-step-number">03</div>
                <div class="ln-step-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <h3 class="ln-step-title">Build together</h3>
                <p class="ln-step-desc">Apply with a short message, get accepted by the owner, and start building. Track progress from Idea to Completed.</p>
            </div>
        </div>
    </div>
</section>


<section class="ln-features">
    <div class="ln-section-inner">
        <div class="ln-section-label">Features</div>
        <h2 class="ln-section-title">Everything you need,<br>nothing you don't</h2>

        <div class="ln-features-grid">

            <div class="ln-feature-card ln-feature-large">
                <div class="ln-feature-card-inner">
                    <div class="ln-feature-icon-wrap" style="background:#f0f0f0">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </div>
                    <h3 class="ln-feature-title">Live search & filters</h3>
                    <p class="ln-feature-desc">Search by title or skill in real time. Filter by project type (Class, Competition, Personal) and status. Results update instantly — no page reload.</p>
                    
                </div>
            </div>

            <div class="ln-feature-card">
                <div class="ln-feature-card-inner">
                    <div class="ln-feature-icon-wrap" style="background:#f0f0f0">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                    </div>
                    <h3 class="ln-feature-title">Apply with a message</h3>
                    <p class="ln-feature-desc">Send a short note explaining why you're the right fit. Project owners review all applicants and accept or reject with one click.</p>
                </div>
            </div>

            <div class="ln-feature-card">
                <div class="ln-feature-card-inner">
                    <div class="ln-feature-icon-wrap" style="background:#f0f0f0">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                    </div>
                    <h3 class="ln-feature-title">Track project status</h3>
                    <p class="ln-feature-desc">Every project moves through Idea → In Progress → Completed. Owners set the status; teammates stay in the loop.</p>
                </div>
            </div>

            <div class="ln-feature-card">
                <div class="ln-feature-card-inner">
                    <div class="ln-feature-icon-wrap" style="background:#f0f0f0">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                        </svg>
                    </div>
                    <h3 class="ln-feature-title">Personal dashboard</h3>
                    <p class="ln-feature-desc">See all your created projects, sent applications, and joined teams in one place. Stats update automatically as you use the platform.</p>
                </div>
            </div>

            

        </div>
    </div>
</section>


<section class="ln-types">
    <div class="ln-section-inner">
        <div class="ln-section-label">Project types</div>
        <h2 class="ln-section-title">Whatever you're building</h2>

        <div class="ln-types-grid">
            <div class="ln-type-card ln-type-class">
                <div class="ln-type-icon">📚</div>
                <h3 class="ln-type-title">Class</h3>
                <p class="ln-type-desc">Find teammates for a semester group project. Share the workload, combine skills, and submit something you're proud of.</p>
                <div class="ln-type-tag">Course work</div>
            </div>
            <div class="ln-type-card ln-type-competition">
                <div class="ln-type-icon">🏆</div>
                <h3 class="ln-type-title">Competition</h3>
                <p class="ln-type-desc">Hackathons, case competitions, design contests. Build a focused team fast and compete at your best.</p>
                <div class="ln-type-tag">Hackathons · Contests</div>
            </div>
            <div class="ln-type-card ln-type-personal">
                <div class="ln-type-icon">💡</div>
                <h3 class="ln-type-title">Personal</h3>
                <p class="ln-type-desc">Have an idea you've been sitting on? Post it, find people who are excited about it, and start building.</p>
                <div class="ln-type-tag">Side projects · Startups</div>
            </div>
        </div>
    </div>
</section>


<section class="ln-cta-banner">
    <div class="ln-cta-inner">
        <h2 class="ln-cta-title">Ready to find your team?</h2>
        <p class="ln-cta-sub">Join UniPair and start collaborating with students who share your ambition.</p>
        <a href="/unipair/pages/register.php" class="ln-btn-hero-primary" style="display:inline-flex">
            Create your account
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="12" x2="19" y2="12"/>
                <polyline points="12 5 19 12 12 19"/>
            </svg>
        </a>
    </div>
</section>


<footer class="ln-footer">
    <div class="ln-footer-inner">
        <div class="ln-footer-logo">
            <span>𝕹</span> UniPair
        </div>

        <div class="ln-footer-links">
            <a href="/unipair/pages/login.php">Log in</a>
            <a href="/unipair/pages/register.php">Sign up</a>
            <a href="/unipair/admin/admin-login.php">Admin</a>
        </div>
    </div>
</footer>

<script>

const nav = document.getElementById('lnNav');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
});


const heroBg = document.getElementById('heroBg');
window.addEventListener('scroll', () => {
    heroBg.style.transform = `translateY(${window.scrollY * 0.35}px)`;
});



const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('ln-visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.ln-step, .ln-feature-card, .ln-type-card').forEach(el => {
    el.classList.add('ln-reveal');
    observer.observe(el);
});
</script>

</body>
</html>