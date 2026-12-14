import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Le toast part dans 3 secondes. S'il arrive pendant que l'onglet est caché,
 * sa minuterie attend le retour de l'utilisateur : il reste affiché 4 secondes après le retour.
 */
export default class extends Controller {
    static targets = ['status'];

    start({ currentTarget: button }) {
        button.disabled = true;
        let left = 3;
        this.statusTarget.textContent = `Changez d'onglet : le toast part dans ${left} s…`;

        const timer = setInterval(() => {
            left -= 1;
            if (left > 0) {
                this.statusTarget.textContent = `Changez d'onglet : le toast part dans ${left} s…`;
                return;
            }

            clearInterval(timer);
            const hidden = document.hidden;
            toast.success('Toast arrivé pendant votre absence', { description: hidden ? 'L\'onglet était caché : la minuterie attendait.' : 'L\'onglet était visible.', duration: 4000 });
            this.statusTarget.textContent = hidden ? 'Envoyé pendant que l\'onglet était caché.' : 'Envoyé avec l\'onglet visible : recommencez en changeant d\'onglet.';
            button.disabled = false;
        }, 1000);
    }
}
