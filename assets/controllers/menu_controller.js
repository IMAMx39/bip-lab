import { Controller } from '@hotwired/stimulus';

/**
 * Menu des exemples sur téléphone. Il se ferme avec Échap et avant que Turbo garde la page en cache.
 */
export default class extends Controller {
    static targets = ['button', 'menu'];

    toggle() {
        this.render(this.buttonTarget.getAttribute('aria-expanded') !== 'true');
    }

    close() {
        this.render(false);
    }

    render(open) {
        this.buttonTarget.setAttribute('aria-expanded', String(open));
        this.menuTarget.classList.toggle('is-open', open);
    }
}
