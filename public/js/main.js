function initSearch() {
    const searchInput = document.getElementById('projectSearch');
    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.project-card[data-searchable]');

        cards.forEach(card => {
            const text = card.getAttribute('data-searchable').toLowerCase();
            card.closest('.project-card-wrapper').style.display =
                text.includes(query) ? '' : 'none';
        });
    });
}


function initTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    if (!tabBtns.length) return;

    
    const urlParams = new URLSearchParams(window.location.search);
    const urlTab    = urlParams.get('tab');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-tab');
            tabBtns.forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById(target)?.classList.add('active');
        });
    });

    
    if (urlTab) {
        const matchBtn = document.querySelector(`.tab-btn[data-tab="tab-${urlTab}"]`);
        if (matchBtn) matchBtn.click();
    }
}


function initEditToggle() {
    const editBtn = document.getElementById('editToggle');
    if (!editBtn) return;

    editBtn.addEventListener('click', function () {
        const inputs = document.querySelectorAll('.editable');
        const isEditing = this.getAttribute('data-editing') === 'true';

        if (isEditing) {
            document.getElementById('profileForm').submit();
        } else {
            inputs.forEach(input => input.removeAttribute('readonly'));
            this.textContent = 'Save Changes';
            this.classList.replace('btn-secondary', 'btn-primary');
            this.setAttribute('data-editing', 'true');
        }
    });
}


function initMobileSidebar() {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
}


function confirmDelete(message) {
    return confirm(message || 'Are you sure? This cannot be undone.');
}


function initFlash() {
    const flash = document.querySelector('.flash');
    if (!flash) return;
    setTimeout(() => {
        flash.style.transition = 'opacity 0.4s';
        flash.style.opacity = '0';
        setTimeout(() => flash.remove(), 400);
    }, 3500);
}

document.addEventListener('DOMContentLoaded', function () {
    initSearch();
    initTabs();
    initEditToggle();
    initMobileSidebar();
    initFlash();
});