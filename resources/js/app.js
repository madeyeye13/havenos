import './bootstrap'

/*
 * Dark mode — reads saved preference from localStorage, falls back to system.
 * Applied immediately before the DOM renders to avoid flash of wrong theme.
 * The data-theme attribute on <html> is what CSS responds to.
 */
;(function () {
    const saved  = localStorage.getItem('haven-theme')
    const system = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
    const theme  = saved ?? system

    document.documentElement.setAttribute('data-theme', theme)
})()

/*
 * Global dark mode toggle function — called from Blade/Livewire toggle button.
 * Updates both the DOM attribute and localStorage so the preference persists.
 */
window.toggleDarkMode = function () {
    const current = document.documentElement.getAttribute('data-theme')
    const next    = current === 'dark' ? 'light' : 'dark'

    document.documentElement.setAttribute('data-theme', next)
    localStorage.setItem('haven-theme', next)
}

/*
 * Listen for system preference changes — only applies if user has not
 * set a manual preference (i.e. localStorage has no saved value).
 */
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (! localStorage.getItem('haven-theme')) {
        document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light')
    }
})