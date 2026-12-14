import { Controller } from '@hotwired/stimulus';

/**
 * Onglets des blocs de code (contrôleur, Twig, YAML…).
 */
export default class extends Controller {
    static targets = ['tab', 'panel'];

    select(event) {
        const index = this.tabTargets.indexOf(event.currentTarget);
        this.tabTargets.forEach((tab, i) => tab.setAttribute('aria-selected', String(i === index)));
        this.panelTargets.forEach((panel, i) => { panel.hidden = i !== index; });
    }
}
