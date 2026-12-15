import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Le toast part dans 3 secondes. S'il arrive pendant que l'onglet est caché,
 * sa minuterie attend le retour de l'utilisateur : il reste affiché 4 secondes après le retour.
 */
export default class extends Controller {
    static targets = ['status'];
    static values = { labels: Object };

    start({ currentTarget: button }) {
        button.disabled = true;
        let left = 3;
        this.statusTarget.textContent = this.labelsValue.countdown.replace('{seconds}', left);

        const timer = setInterval(() => {
            left -= 1;
            if (left > 0) {
                this.statusTarget.textContent = this.labelsValue.countdown.replace('{seconds}', left);
                return;
            }

            clearInterval(timer);
            const hidden = document.hidden;
            toast.success('Toast arrivé pendant votre absence', { description: hidden ? 'L\'onglet était caché : la minuterie attendait.' : 'L\'onglet était visible.', duration: 4000 });
            this.statusTarget.textContent = hidden ? this.labelsValue.hidden : this.labelsValue.visible;
            button.disabled = false;
        }, 1000);
    }
}
