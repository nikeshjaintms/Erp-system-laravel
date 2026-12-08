/**
 * Custom Bootstrap 5 Admin Theme JavaScript for ERP System
 * Handles Sidebar toggle, Theme switcher (dark/light), tooltips, search shortcut, and UX animations
 */

(function () {
    'use strict';

    // Theme Management (Light / Dark)
    const THEME_STORAGE_KEY = 'erp-theme-mode';
    const SIDEBAR_STORAGE_KEY = 'erp-sidebar-state';

    function initTheme() {
        const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');

        applyTheme(activeTheme);

        const themeToggleBtn = document.getElementById('themeToggleBtn');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function () {
                const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                applyTheme(newTheme);
                localStorage.setItem(THEME_STORAGE_KEY, newTheme);
            });
        }
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        const themeIcon = document.getElementById('themeIcon');
        const themeToggleBtn = document.getElementById('themeToggleBtn');

        if (themeIcon) {
            if (theme === 'dark') {
                // In Dark mode: show Sun icon to switch to Light mode
                themeIcon.className = 'bi bi-sun-fill text-warning';
                if (themeToggleBtn) {
                    themeToggleBtn.setAttribute('title', 'Switch to Light Mode');
                    themeToggleBtn.setAttribute('aria-label', 'Switch to Light Mode');
                    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                        const tt = bootstrap.Tooltip.getInstance(themeToggleBtn);
                        if (tt && typeof tt.setContent === 'function') {
                            tt.setContent({ '.tooltip-inner': 'Switch to Light Mode' });
                        }
                    }
                }
            } else {
                // In Light mode: show Moon icon to switch to Dark mode
                themeIcon.className = 'bi bi-moon-stars-fill text-primary';
                if (themeToggleBtn) {
                    themeToggleBtn.setAttribute('title', 'Switch to Dark Mode');
                    themeToggleBtn.setAttribute('aria-label', 'Switch to Dark Mode');
                    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                        const tt = bootstrap.Tooltip.getInstance(themeToggleBtn);
                        if (tt && typeof tt.setContent === 'function') {
                            tt.setContent({ '.tooltip-inner': 'Switch to Dark Mode' });
                        }
                    }
                }
            }
        }

        // Dynamically update favicon based on active theme
        const appFavicon = document.getElementById('appFavicon');
        if (appFavicon) {
            const darkUrl = appFavicon.getAttribute('data-dark-href');
            const lightUrl = appFavicon.getAttribute('data-light-href');
            if (darkUrl && lightUrl) {
                appFavicon.href = theme === 'dark' ? darkUrl : lightUrl;
            }
        }
    }

    // Sidebar Management
    function initSidebar() {
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const savedSidebarState = localStorage.getItem(SIDEBAR_STORAGE_KEY);

        // Apply saved desktop state
        if (window.innerWidth >= 992 && savedSidebarState === 'collapsed') {
            document.body.classList.add('sidebar-collapsed');
        }

        if (sidebarToggleBtn) {
            sidebarToggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                if (window.innerWidth < 992) {
                    // Mobile Drawer
                    document.body.classList.toggle('sidebar-mobile-show');
                } else {
                    // Desktop Collapse
                    document.body.classList.toggle('sidebar-collapsed');
                    const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                    localStorage.setItem(SIDEBAR_STORAGE_KEY, isCollapsed ? 'collapsed' : 'expanded');
                }
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function () {
                document.body.classList.remove('sidebar-mobile-show');
            });
        }

        // Close mobile sidebar on window resize up
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                document.body.classList.remove('sidebar-mobile-show');
            }
        });
    }

    // Initialize Bootstrap 5 Tooltips & Popovers
    function initBootstrapComponents() {
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        }
    }

    // Search Input Keyboard Shortcut (Ctrl+K or Cmd+K)
    function initSearchShortcut() {
        const searchInput = document.getElementById('globalSearchInput');
        if (!searchInput) return;

        window.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    }

    // Auto-configure table dropdowns to use fixed positioning and prevent container clipping / scrollbars
    function initTableDropdowns() {
        document.addEventListener('show.bs.dropdown', function (event) {
            const toggle = event.target;
            if (toggle && toggle.closest('.table-responsive, .table-erp')) {
                const dropdown = typeof bootstrap !== 'undefined' ? bootstrap.Dropdown.getOrCreateInstance(toggle) : null;
                if (dropdown) {
                    dropdown._config.boundary = 'viewport';
                    dropdown._config.popperConfig = Object.assign({}, dropdown._config.popperConfig, {
                        strategy: 'fixed'
                    });
                }
            }
        });
    }

    // Auto-dismiss alert-dismissible flash & status messages after 5 seconds
    function initAutoDismissAlerts() {
        const alerts = document.querySelectorAll('.alert.alert-dismissible');
        if (!alerts.length) return;

        alerts.forEach(function (alertEl) {
            if (alertEl.dataset.autoDismissBound === 'true') return;
            alertEl.dataset.autoDismissBound = 'true';

            const delayAttr = parseInt(alertEl.getAttribute('data-auto-dismiss'), 10);
            const delay = !isNaN(delayAttr) && delayAttr > 0 ? delayAttr : 5000;

            window.setTimeout(function () {
                if (!document.body.contains(alertEl)) return;

                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                } else {
                    alertEl.classList.remove('show');
                    window.setTimeout(function () {
                        if (alertEl.parentNode) {
                            alertEl.parentNode.removeChild(alertEl);
                        }
                    }, 150);
                }
            }, delay);
        });
    }

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initSidebar();
        initBootstrapComponents();
        initSearchShortcut();
        initTableDropdowns();
        initAutoDismissAlerts();
    });
})();
