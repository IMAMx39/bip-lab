import { Controller } from '@hotwired/stimulus';
import { prompt } from '@imamx95/bip';

/**
 * Demande le motif dans un dialogue Bip, puis envoie le formulaire.
 */
export default class extends Controller {
    static targets = ['reason'];
    static values = { labels: Object };

    async ask(event) {
        if (this.reasonTarget.value) return; // motif déjà saisi : envoi normal

        event.preventDefault();
        const reason = await prompt({
            title: this.labelsValue.title,
            label: this.labelsValue.reason,
            required: true,
            multiline: true,
            trigger: event.submitter,
        });
        if (reason === null) return;

        this.reasonTarget.value = reason;
        this.element.requestSubmit(event.submitter);
    }
}
