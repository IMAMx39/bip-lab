import { Controller } from '@hotwired/stimulus';

/**
 * Menu des exemples, sur téléphone et sur l'accueil. Il se ferme avec Échap, au clic à côté et avant que Turbo garde la page en cache.
 */
export default class extends Controller {
    static targets = ['button', 'menu'];

    toggle() {
        this.render(this.buttonTarget.getAttribute('aria-expanded') !== 'true');
    }

    close() {
        this.render(false);
    }

    closeOutside({ target }) {
        if (!this.menuTarget.contains(target) && !this.buttonTarget.contains(target)) this.close();
    }

    render(open) {
        this.buttonTarget.setAttribute('aria-expanded', String(open));
        this.menuTarget.classList.toggle('is-open', open);
    }
}
