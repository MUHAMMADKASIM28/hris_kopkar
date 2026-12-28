import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// PWA shell: only public static assets are cached; private pages and API data are never cached.
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch((error) => {
            console.error('PWA service worker registration failed:', error);
        });
    });
}

let deferredInstallPrompt = null;
window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredInstallPrompt = event;
    const button = document.getElementById('pwa-install-button');
    if (button) button.hidden = false;
});
window.addEventListener('appinstalled', () => {
    deferredInstallPrompt = null;
    const button = document.getElementById('pwa-install-button');
    if (button) button.hidden = true;
});
document.addEventListener('click', async (event) => {
    const button = event.target.closest('#pwa-install-button');
    if (!button || !deferredInstallPrompt) return;
    deferredInstallPrompt.prompt();
    await deferredInstallPrompt.userChoice;
    deferredInstallPrompt = null;
    button.hidden = true;
});
