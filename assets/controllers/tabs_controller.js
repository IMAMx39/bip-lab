import { Controller } from '@hotwired/stimulus';

/**
 * Onglets des blocs de code (contrôleur, Twig, YAML…) et copie du fichier affiché.
 */
export default class extends Controller {
    static targets = ['tab', 'panel', 'copyLabel'];
    static values = { copied: String };

    connect() {
        this.copyText = this.copyLabelTarget.textContent;
    }

    disconnect() {
        clearTimeout(this.timer);
        this.copyLabelTarget.textContent = this.copyText;
    }

    select(event) {
        const index = this.tabTargets.indexOf(event.currentTarget);
        this.tabTargets.forEach((tab, i) => tab.setAttribute('aria-selected', String(i === index)));
        this.panelTargets.forEach((panel, i) => { panel.hidden = i !== index; });
    }

    async copy() {
        await navigator.clipboard.writeText(this.panelTargets.find((panel) => !panel.hidden).textContent.trim());

        this.copyLabelTarget.textContent = this.copiedValue;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => { this.copyLabelTarget.textContent = this.copyText; }, 1500);
    }
}
