import { Controller } from '@hotwired/stimulus';
import { prompt } from '@imamx95/bip';

/**
 * Demande le motif dans un dialogue Bip, puis envoie le formulaire.
 */
export default class extends Controller {
    static targets = ['reason'];

    async ask(event) {
        if (this.reasonTarget.value) return; // motif déjà saisi : envoi normal

        event.preventDefault();
        const reason = await prompt({
            title: 'Refuser le devis D-42',
            label: 'Motif du refus',
            required: true,
            multiline: true,
            trigger: event.submitter,
        });
        if (reason === null) return;

        this.reasonTarget.value = reason;
        this.element.requestSubmit(event.submitter);
    }
}
