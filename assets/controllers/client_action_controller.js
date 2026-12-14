import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Bouton d'action qui appelle une fonction (onClick), sans URL ni requête.
 */
export default class extends Controller {
    static targets = ['line', 'remove'];

    remove() {
        this.toggle(false);
        toast.info('3 lignes supprimées', {
            id: 'lines',
            duration: 8000,
            actions: [{ label: 'Annuler', onClick: () => this.restore() }],
        });
    }

    restore() {
        this.toggle(true);
        toast.success('Lignes restaurées', { id: 'lines' });
    }

    toggle(visible) {
        this.lineTargets.forEach((line) => { line.hidden = !visible; });
        this.removeTarget.disabled = !visible;
    }
}
