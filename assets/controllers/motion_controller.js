import { Controller } from '@hotwired/stimulus';
import { prefersReducedMotion, toast } from '@imamx95/bip';

/**
 * Affiche si le navigateur demande des animations réduites, et suit le changement en direct.
 */
export default class extends Controller {
    static targets = ['status'];

    connect() {
        this.query = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.render = this.render.bind(this);
        this.query.addEventListener('change', this.render);
        this.render();
    }

    disconnect() {
        this.query.removeEventListener('change', this.render);
    }

    render() {
        this.statusTarget.textContent = prefersReducedMotion()
            ? 'Animations réduites : oui. Les toasts apparaissent sans ressort.'
            : 'Animations réduites : non. Les toasts sont animés par le ressort.';
    }

    show() {
        toast.success('Commande C-1041 expédiée');
    }
}
