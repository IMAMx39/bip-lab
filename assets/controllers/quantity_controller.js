import { Controller } from '@hotwired/stimulus';
import { prompt, toast } from '@imamx95/bip';

/**
 * prompt() avec un champ numérique et une validation : l'erreur s'affiche sous le champ, le dialogue reste ouvert.
 */
export default class extends Controller {
    async ask({ currentTarget }) {
        const quantity = await prompt({
            title: 'Quantité à commander',
            message: 'ART-1188, clavier mécanique. 12 en stock.',
            label: 'Quantité',
            type: 'number',
            value: '1',
            confirmLabel: 'Commander',
            trigger: currentTarget,
            validate: (value) => {
                if (!(Number(value) > 0)) return 'La quantité doit être positive.';
                if (Number(value) > 12) return 'Il n\'y en a que 12 en stock.';
            },
        });

        if (quantity !== null) {
            toast.success(`${quantity} × ART-1188 commandé${Number(quantity) > 1 ? 's' : ''}`);
        }
    }
}
