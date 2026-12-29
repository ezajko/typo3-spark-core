// ETF UNSA - Early theme initializer (loaded in <head> before paint)
// Author: Ernedin Zajko <ezajko@root.ba>
// License: GPL-2.0-or-later

(function () {
    try {
        var mode = localStorage.getItem('ez-mode') || 'light';
        var theme = localStorage.getItem('ez-theme') || 'blue';
        document.documentElement.setAttribute('data-bs-theme', mode);
        document.documentElement.setAttribute('data-site-theme', theme);
    } catch (e) {
        // Ignore storage access errors (e.g. private browsing restrictions)
    }
})();
