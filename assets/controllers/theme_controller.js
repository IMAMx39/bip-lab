import { Controller } from '@hotwired/stimulus';

/**
 * Thème clair, sombre ou automatique (celui du système).
 * Bip lit data-theme sur <html> : toasts, alertes et dialogues changent avec la page.
 */
export default class extends Controller {
    static targets = ['choice'];

    connect() {
        this.render();
    }

    choose({ params: { theme } }) {
        if (theme === 'auto') {
            delete document.documentElement.dataset.theme;
            localStorage.removeItem('lab-theme');
        } else {
            document.documentElement.dataset.theme = theme;
            localStorage.setItem('lab-theme', theme);
        }

        // Plusieurs sélecteurs peuvent être sur la page (barre du haut, exemple Apparence)
        document.dispatchEvent(new CustomEvent('lab:theme'));
    }

    render() {
        const current = document.documentElement.dataset.theme ?? 'auto';
        this.choiceTargets.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.themeThemeParam === current));
        });
    }
}
