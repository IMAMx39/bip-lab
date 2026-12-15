import { Controller } from '@hotwired/stimulus';
import { prompt, toast } from '@imamx95/bip';

/**
 * prompt() avec un champ numérique et une validation : l'erreur s'affiche sous le champ, le dialogue reste ouvert.
 */
export default class extends Controller {
    static values = { labels: Object };

    async ask({ currentTarget }) {
        const quantity = await prompt({
            title: this.labelsValue.title,
            message: this.labelsValue.message,
            label: this.labelsValue.quantity,
            type: 'number',
            value: '1',
            confirmLabel: this.labelsValue.order,
            trigger: currentTarget,
            validate: (value) => {
                if (!(Number(value) > 0)) return this.labelsValue.positive;
                if (Number(value) > 12) return this.labelsValue.stock;
            },
        });

        if (quantity !== null) {
            toast.success(`${quantity} × ART-1188 commandé${Number(quantity) > 1 ? 's' : ''}`);
        }
    }
}
