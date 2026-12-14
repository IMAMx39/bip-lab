import { Controller } from '@hotwired/stimulus';

/**
 * Mode sombre du framework CSS de la page : data-bs-theme pour Bootstrap, classe dark ou light pour Tailwind.
 * Bip lit ces mêmes marqueurs : il n'y a rien d'autre à faire.
 */
export default class extends Controller {
    static values = { framework: String };

    dark() {
        this.apply('dark');
    }

    light() {
        this.apply('light');
    }

    apply(theme) {
        const html = document.documentElement;
        if (this.frameworkValue === 'bootstrap') {
            html.dataset.bsTheme = theme;
        } else {
            html.classList.toggle('dark', theme === 'dark');
            html.classList.toggle('light', theme === 'light');
        }
    }
}
