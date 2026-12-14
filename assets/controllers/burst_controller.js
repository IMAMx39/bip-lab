import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

const TYPES = ['success', 'error', 'warning', 'info'];

/**
 * 20 toasts en une seconde : seuls max_visible restent à l'écran, et une rafale ne fait qu'un son.
 */
export default class extends Controller {
    static targets = ['sound'];

    run() {
        const sound = this.soundTarget.checked;

        for (let i = 1; i <= 20; i++) {
            setTimeout(() => {
                toast({ type: TYPES[i % TYPES.length], title: `Toast ${i} sur 20`, sound }); // sound: false coupe le son
            }, i * 50);
        }
    }
}
