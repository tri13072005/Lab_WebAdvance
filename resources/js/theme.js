const lightClasses = ['bg-gradient-to-r', 'from-rose-100', 'to-teal-100'];

function applyTheme(theme) {
    const root = document.documentElement;
    const body = document.body;
    const dark = theme === 'theme-dark' || (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches);

    root.classList.toggle('theme-dark', dark);
    root.classList.toggle('theme-light', !dark);
    body.classList.remove(...lightClasses, 'bg-background');

    if (!dark) body.classList.add(...lightClasses);
    else body.classList.add('bg-background');
}

window.applyCoffeeTheme = applyTheme;
applyTheme(window.coffeeTheme || 'auto');

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    if ((window.coffeeTheme || 'auto') === 'auto') applyTheme('auto');
});

let livewireThemeListenerRegistered = false;

function registerLivewireThemeListener() {
    if (!window.Livewire || livewireThemeListenerRegistered) return;
    livewireThemeListenerRegistered = true;

    window.Livewire.on('theme-changed', (event) => {
        window.coffeeTheme = event.theme;
        applyTheme(event.theme);
    });
}

document.addEventListener('livewire:init', registerLivewireThemeListener, { once: true });
registerLivewireThemeListener();
