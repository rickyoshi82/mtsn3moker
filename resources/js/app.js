import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

const THEME_STORAGE_KEY = 'theme';

/**
 * Determine whether dark mode is currently active on the document.
 */
function isDarkTheme() {
    return document.documentElement.classList.contains('dark');
}

/**
 * Update every theme switch button so its accessible state matches the page.
 */
function syncThemeToggles() {
    const isDark = isDarkTheme();
    const title = isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-checked', isDark ? 'true' : 'false');
        toggle.setAttribute('title', title);
    });
}

/**
 * Apply the chosen color scheme to the document and persist it when requested.
 */
function applyTheme(theme, persist = true) {
    const isDark = theme === 'dark';

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';

    if (persist) {
        try {
            localStorage.setItem(THEME_STORAGE_KEY, theme);
        } catch (error) {
            // Ignore storage failures (e.g. private browsing restrictions).
        }
    }

    syncThemeToggles();
}

function toggleTheme() {
    applyTheme(isDarkTheme() ? 'light' : 'dark');
}

window.toggleTheme = toggleTheme;

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-theme-toggle]');

    if (toggle) {
        toggleTheme();
    }
});

// Keep tabs and windows in sync when the theme changes elsewhere.
window.addEventListener('storage', (event) => {
    if (event.key === THEME_STORAGE_KEY) {
        applyTheme(event.newValue === 'dark' ? 'dark' : 'light', false);
    }
});

// Follow system preference changes as long as the user has not picked a theme.
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    let stored = null;

    try {
        stored = localStorage.getItem(THEME_STORAGE_KEY);
    } catch (error) {
        stored = null;
    }

    if (!stored) {
        applyTheme(event.matches ? 'dark' : 'light', false);
    }
});

syncThemeToggles();

const ALERT_DISMISS_DELAY = 3000;
const ALERT_FADE_DURATION = 300;

/**
 * Fade out an alert banner and remove it from the DOM.
 */
function dismissAlert(alert) {
    if (alert.dataset.dismissed === 'true') {
        return;
    }

    alert.dataset.dismissed = 'true';
    alert.classList.remove('fade-in');
    alert.classList.add('alert-dismissing');

    window.setTimeout(() => {
        const wrapper = alert.parentElement;

        alert.remove();

        // Remove the now empty wrapper so it does not leave a gap behind.
        if (wrapper && wrapper.children.length === 0 && wrapper.textContent.trim() === '') {
            wrapper.remove();
        }
    }, ALERT_FADE_DURATION);
}

/**
 * Schedule an alert banner to be dismissed automatically after it is shown.
 * Alerts marked with `data-persistent` stay visible and are never dismissed.
 */
function scheduleAlertDismissal(alert) {
    if (alert.dataset.persistent !== undefined) {
        return;
    }

    if (alert.dataset.dismissScheduled === 'true') {
        return;
    }

    alert.dataset.dismissScheduled = 'true';
    window.setTimeout(() => dismissAlert(alert), ALERT_DISMISS_DELAY);
}

/**
 * Auto-dismiss every alert banner inside the given root.
 */
function autoDismissAlerts(root = document) {
    root.querySelectorAll('.alert').forEach(scheduleAlertDismissal);
}

autoDismissAlerts();

// Also handle alert banners injected after the initial page load.
new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
            if (!(node instanceof HTMLElement)) {
                return;
            }

            if (node.classList.contains('alert')) {
                scheduleAlertDismissal(node);
            }

            autoDismissAlerts(node);
        });
    });
}).observe(document.body, { childList: true, subtree: true });

Alpine.start();
