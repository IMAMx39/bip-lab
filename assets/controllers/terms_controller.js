import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * bip:dialog:open et bip:dialog:close, émis par le <dialog> et remontés jusqu'ici.
 */
export default class extends Controller {
    static targets = ['openedAt'];
    static values = { opened: String };

    opened() {
        this.openedAt = Date.now();
        this.openedAtTarget.textContent = this.openedValue.replace('{time}', new Date().toLocaleTimeString(document.documentElement.lang));
    }

    closed({ detail: { returnValue } }) {
        const seconds = Math.round((Date.now() - this.openedAt) / 1000);

        if (returnValue === 'accept') {
            toast.success('Conditions acceptées', { description: `Lues en ${seconds} s.` });
        } else {
            toast.warning('Conditions refusées', { description: 'Le compte reste en lecture seule.' });
        }
    }
}
