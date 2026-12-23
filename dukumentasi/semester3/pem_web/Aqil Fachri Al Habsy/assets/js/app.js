/* ============================================================
   TaskFlow — JavaScript
   ============================================================ */

document.documentElement.classList.add('js-enabled');

document.addEventListener('DOMContentLoaded', function () {

    // --- Flash message close buttons ---
    document.querySelectorAll('.alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var alert = this.closest('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.2s ease';
                alert.style.opacity = '0';
                setTimeout(function () { alert.remove(); }, 200);
            }
        });
    });

    // --- Password visibility toggle ---
    document.querySelectorAll('.password-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var wrapper = this.closest('.password-wrapper');
            if (!wrapper) return;
            var input = wrapper.querySelector('input');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                this.textContent = 'Sembunyikan';
                this.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                this.textContent = 'Tampilkan';
                this.setAttribute('aria-label', 'Tampilkan password');
            }
        });
    });

    // --- Mobile sidebar toggle ---
    var hamburger = document.querySelector('.hamburger');
    var sidebar = document.querySelector('.sidebar');
    var overlay = document.querySelector('.sidebar-overlay');

    if (hamburger && sidebar) {
        var mobileNavigation = window.matchMedia('(max-width: 768px)');

        function syncSidebarAccessibility() {
            if (mobileNavigation.matches && !sidebar.classList.contains('open')) {
                sidebar.setAttribute('inert', '');
                sidebar.setAttribute('aria-hidden', 'true');
            } else {
                sidebar.removeAttribute('inert');
                sidebar.setAttribute('aria-hidden', 'false');
            }
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('open');
            hamburger.setAttribute('aria-expanded', 'false');
            hamburger.setAttribute('aria-label', 'Buka navigasi');
            syncSidebarAccessibility();
        }

        hamburger.addEventListener('click', function () {
            var isOpen = sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('open', isOpen);
            hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            hamburger.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
            syncSidebarAccessibility();
        });

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                closeSidebar();
                hamburger.focus();
            }
        });

        if (typeof mobileNavigation.addEventListener === 'function') {
            mobileNavigation.addEventListener('change', closeSidebar);
        } else {
            mobileNavigation.addListener(closeSidebar);
        }
        syncSidebarAccessibility();
    }

    // --- Delete confirmation ---
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            var message = this.getAttribute('data-confirm') || 'Apakah Anda yakin?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

});
